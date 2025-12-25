<?php

namespace App\Controller\ConnectionRequest;

use ApiPlatform\Metadata\Exception\AccessDeniedException;
use App\Component\ConnectionRequest\ConnectionRequestFactory;
use App\Component\ConnectionRequest\ConnectionRequestManager;
use App\Entity\ConnectionRequest;
use App\Repository\ConnectionRequestRepository;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class ConnectionRequestCreateAction extends AbstractController
{
    public function __invoke(
        ConnectionRequest $data,
        Security $security,
        ConnectionRequestRepository $repository,
        ConnectionRequestFactory $factory,
        ConnectionRequestManager $manager,
    ): ConnectionRequest {
        $currentUser = $security->getUser();
        $receiver = $data->getReceiver();

        if (!$currentUser instanceof User) {
            throw new AccessDeniedException("You must be logged in to do this.");
        }

        if ($currentUser === $receiver) {
            throw new BadRequestHttpException("You cannot connect with yourself");
        }

        if ($repository->findOneBy(['sender' => $receiver, 'receiver' => $currentUser])) {
            throw new BadRequestHttpException("A connection request already exists between these users.");
        } elseif ($repository->findOneBy(['sender' => $currentUser, 'receiver' => $receiver])) {
            throw new BadRequestHttpException("A connection request already exists between these users.");
        }

        $connection = $factory->create(
            $currentUser,
            $receiver,
            'PENDING'
        );

        $manager->save($connection, true);

        return $connection;
    }
}
