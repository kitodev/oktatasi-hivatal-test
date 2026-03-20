<?php

declare(strict_types=1);

use App\Application\Clock\SystemClock;
use App\Application\Admission\AdmissionPointCalculator;
use App\Application\Admission\DefaultBonusPointCalculator;
use App\Application\HealthService;
use App\Domain\Admission\CalculationNotPossibleException;
use App\Infrastructure\Admission\InMemoryProgramRequirementsProvider;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();
$healthService = new HealthService(new SystemClock());
$admissionCalculator = new AdmissionPointCalculator(
    new InMemoryProgramRequirementsProvider(),
    new DefaultBonusPointCalculator()
);

$app->addBodyParsingMiddleware();

$app->options('/{routes:.+}', function (Request $request, Response $response): Response {
    return $response;
});

$app->add(function (Request $request, $handler): Response {
    $response = $handler->handle($request);

    return $response
        ->withHeader('Access-Control-Allow-Origin', '*')
        ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization')
        ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
});

$app->get('/api/health', function (Request $request, Response $response) use ($healthService): Response {
    $payload = json_encode($healthService->check()->toArray(), JSON_THROW_ON_ERROR);

    $response->getBody()->write($payload);

    return $response->withHeader('Content-Type', 'application/json');
});

$app->post('/api/admission-score', function (Request $request, Response $response) use ($admissionCalculator): Response {
    try {
        $data = $request->getParsedBody();
        if (!is_array($data)) {
            $rawBody = (string) $request->getBody();
            if ($rawBody !== '') {
                $decoded = json_decode($rawBody, true);
                if (is_array($decoded)) {
                    $data = $decoded;
                }
            }
        }

        if (!is_array($data)) {
            throw new CalculationNotPossibleException('Ervenytelen bemeneti adat.');
        }

        $payload = json_encode($admissionCalculator->calculate($data)->toArray(), JSON_THROW_ON_ERROR);
        $response->getBody()->write($payload);

        return $response->withHeader('Content-Type', 'application/json');
    } catch (CalculationNotPossibleException $exception) {
        $payload = json_encode(
            [
                'error' => $exception->getMessage(),
            ],
            JSON_THROW_ON_ERROR
        );

        $response->getBody()->write($payload);

        return $response
            ->withStatus(422)
            ->withHeader('Content-Type', 'application/json');
    }
});

$app->run();
