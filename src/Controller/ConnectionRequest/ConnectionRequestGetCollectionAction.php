<?php

namespace App\Controller\ConnectionRequest;

use App\Entity\ConnectionRequest;
use App\Entity\User;
use App\Repository\ConnectionRequestRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;

class ConnectionRequestGetCollectionAction extends AbstractController
{
    public function __invoke(
        ConnectionRequestRepository $repository,
        Security $security,
    ): array {
        /** @var User $currentUser */
        $currentUser = $security->getUser();
        $sortedReceiver = $repository
            ->findByReceiverAndStatus($currentUser->getId());

        return $sortedReceiver;
    }
}
