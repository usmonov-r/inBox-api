<?php

namespace App\Controller\ConnectionRequest;

use ApiPlatform\Metadata\Exception\AccessDeniedException;
use App\Component\ConnectionRequest\ConnectionRequestManager;
use App\Entity\ConnectionRequest;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;

class ConnectionRequestDeleteAction extends AbstractController
{
    public function __invoke(
        ConnectionRequest $data,
        Security $security,
        ConnectionRequestManager $requestManager,
    ): void {
        /** @var User $currentUser */
        $currentUser = $security->getUser();

        if ($currentUser !== $data->getSender()) {
            throw new AccessDeniedException("You cannot delete a request you didn't send.");
        }

        $requestManager->delete($data, true);
    }
}
