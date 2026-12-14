<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Prototype\HomeFixtures;

final class PrototypeController
{
    private const SCENARIOS = ['ativo', 'novo', 'em-dia'];

    private readonly HomeFixtures $fixtures;

    public function __construct(
        private readonly Request $request,
        private readonly View $view,
        ?HomeFixtures $fixtures = null,
    ) {
        $this->fixtures = $fixtures ?? new HomeFixtures();
    }

    public function index(): Response
    {
        $scenario = $this->resolveScenario($this->request->query('cenario'));

        return Response::html($this->view->render('pages/prototype', [
            'title' => 'Início experimental — JZL Movies',
            'scenario' => $scenario,
            'scenarioLabels' => [
                'ativo' => 'Usuário ativo',
                'novo' => 'Usuário novo',
                'em-dia' => 'Usuário em dia',
            ],
            'referenceDate' => HomeFixtures::REFERENCE_DATE,
            'referenceDateLabel' => HomeFixtures::REFERENCE_DATE_LABEL,
            ...$this->fixtures->forScenario($scenario),
        ], 'layouts/prototype'));
    }

    private function resolveScenario(mixed $candidate): string
    {
        if (!is_string($candidate) || !in_array($candidate, self::SCENARIOS, true)) {
            return 'ativo';
        }

        return $candidate;
    }
}
