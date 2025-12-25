<?php

namespace App\Controller\ConnectionRequest;

use App\Entity\User;
use App\Repository\ConnectionRequestRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;

class ConnectionRequestsFindMySendsAction extends AbstractController
{
    public function __invoke(
        ConnectionRequestRepository $repository,
        Security $security
    ): array {
        /** @var User $currentUser */
        $currentUser = $security->getUser();
        $mySends = $repository->findByMySends($currentUser->getId());

        return $mySends;
    }
}
