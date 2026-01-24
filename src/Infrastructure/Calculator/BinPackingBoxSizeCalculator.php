<?php

declare(strict_types=1);

namespace App\Infrastructure\Calculator;

use App\Domain\Model\Package;
use App\Domain\Model\Product;
use App\Domain\ValueObject\Dimension;
use App\Infrastructure\Entity\Packaging;
use Doctrine\Common\Collections\Collection;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;

final readonly class BinPackingBoxSizeCalculator implements BoxSizeCalculatorInterface
{
    public function __construct(
        private ClientInterface $httpClient,
        private string $username,
        private string $apiKey,
    ) {
    }

    public function calculate(Collection $products, Collection $availableBoxes): Package
    {
        try {
            $response = $this->httpClient->sendRequest(
                new Request(
                    'POST',
                    '/packer/packIntoMany',
                    body: json_encode(
                        [
                            'username' => $this->username,
                            'api_key' => $this->apiKey,
                            'bins' => $availableBoxes->map(
                                static fn (Packaging $package): array => [
                                    'id' => $package->id,
                                    'w' => $package->width,
                                    'h' => $package->height,
                                    'd' => $package->length,
                                    'max_wg' => $package->maxWeight,
                                ],
                            )->toArray(),
                            'items' => $products->map(
                                static fn (Product $product): array => [
                                    'id' => mt_rand(),
                                    'w' => $product->width->value,
                                    'h' => $product->height->value,
                                    'd' => $product->length->value,
                                    'wg' => $product->weight->value,
                                    'vr' => true,
                                    'q' => 1,
                                ],
                            )->toArray(),
                        ],
                    ),
                ),
            );

            $payload = json_decode($response->getBody()->getContents(), true);
            if (
                null === $payload
                || !(array_key_exists('response', $payload) && is_array($payload['response']))
                || !(
                    array_key_exists('bins_packed', $payload['response'])
                    && is_array($payload['response']['bins_packed']))
                || 0 === count($payload['response']['bins_packed'])
                || !(
                    array_key_exists('bin_data', $payload['response']['bins_packed'][0])
                    && is_array($payload['response']['bins_packed'][0]['bin_data'])
                ) || !(
                    array_key_exists('w', $payload['response']['bins_packed'][0]['bin_data'])
                    && is_numeric($payload['response']['bins_packed'][0]['bin_data']['w'])
                ) || !(
                    array_key_exists('h', $payload['response']['bins_packed'][0]['bin_data'])
                    && is_numeric($payload['response']['bins_packed'][0]['bin_data']['h']))
                || !(
                    array_key_exists('d', $payload['response']['bins_packed'][0]['bin_data'])
                    && is_numeric($payload['response']['bins_packed'][0]['bin_data']['d'])
                )
            ) {
                /**
                 * @TODO: most likely case when there is no available box for really huge product
                 *        lands here; it should be investigated and covered with specific exception
                 *        for the case, so it is handled differently than response with 500 status code
                 */
                throw new \UnexpectedValueException('Unexpected value returned by 3DBP');
            }

            $bin = $payload['response']['bins_packed'][0]['bin_data'];

            /**
             * Returning package size instead of package ID so external services do not rely
             * on internal ID we gave to available boxes in this particular service
             */
            return new Package(
                new Dimension($bin['w']),
                new Dimension($bin['h']),
                new Dimension($bin['d']),
            );
        } catch (ClientExceptionInterface $exception) {
            throw new \RuntimeException('Cannot get response from 3DBP', previous: $exception);
        }
    }
}
