<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;

class UserSuggestionAction extends AbstractController
{
    public function __invoke(
        UserRepository $repository,
        Security $security
    ): array {
        /** @var User $currentUser */
        $currentUser = $security->getUser();
        $suggestions = $repository->findSuggestions($currentUser->getId());

        return $suggestions;
    }
}
