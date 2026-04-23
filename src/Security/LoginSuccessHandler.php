<?php
namespace App\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;
use Symfony\Component\Routing\RouterInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
public function __construct(private RouterInterface $router) {}

public function onAuthenticationSuccess(Request $request, TokenInterface $token): Response
{
$user = $token->getUser();

if (in_array('ROLE_ADMIN', $user->getRoles())) {
$redirectUrl = $this->router->generate('admin_dashboard');
} elseif (in_array('ROLE_DELIVERY', $user->getRoles())) {
$redirectUrl = $this->router->generate('delivery_dashboard');
} else {
$redirectUrl = $this->router->generate('client_dashboard');
}

return new RedirectResponse($redirectUrl);
}
}
