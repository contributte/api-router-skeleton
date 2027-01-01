<?php declare(strict_types = 1);

namespace App\Controllers;

use Contributte\ApiRouter\ApiRoute;
use Nette\Application\Request;
use Nette\Application\Response;
use Nette\Application\Responses\JsonResponse;

/**
 * API for logging users in
 */
#[ApiRoute(
	'/api/login',
	presenter: 'Login',
	methods: ['POST' => 'run'],
	format: 'json',
)]
final class LoginController extends AbstractController
{

	public function run(Request $request): Response
	{
		return new JsonResponse($this->apiResponseFormatter->formatMessage('Hello'));
	}

}
