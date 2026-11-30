<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\Dto\Comment\CreateCommentRequest;
use App\Application\Dto\Comment\UpdateCommentRequest;
use App\Application\Dto\Query\CommentQuery;
use App\Domain\Entity\Comment;
use App\Domain\Entity\User;
use App\Domain\Enum\SortOrder;
use App\Domain\Exception\NotFoundException;
use App\Domain\Exception\ValidationException;
use App\Domain\Repository\CommentRepositoryInterface;
use App\Domain\Repository\TaskRepositoryInterface;

class CommentService
{
    public function __construct(
        private readonly CommentRepositoryInterface $commentRepository,
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly UserFilterResolver $userFilterResolver,
    ) {
    }

    /** @return Comment[] */
    public function getCommentsForUser(User $user, CommentQuery $query): array
    {
        if (null !== $query->taskId) {
            $task = $this->taskRepository->findById($query->taskId);
            if (!$task) {
                throw new NotFoundException('Task not found');
            }
        }

        $userFilter = $this->userFilterResolver->resolve($user);

        return $this->commentRepository->findByFilters(
            $userFilter,
            $query->taskId,
            $query->q,
            $query->sort,
            $query->order ?? SortOrder::ASC->value,
            $query->limit,
            $query->offset,
        );
    }

    public function getCommentById(int $id): Comment
    {
        $comment = $this->commentRepository->findById($id);
        if (!$comment) {
            throw new NotFoundException('Comment not found');
        }

        return $comment;
    }

    /** @return Comment[] */
    public function getCommentsByTaskIdForUser(int $taskId, User $user, CommentQuery $query): array
    {
        $task = $this->taskRepository->findById($taskId);
        if (!$task) {
            throw new NotFoundException('Task not found');
        }
        $userFilter = $this->userFilterResolver->resolve($user);

        return $this->commentRepository->findByFilters(
            $userFilter,
            $taskId,
            $query->q,
            $query->sort,
            $query->order ?? SortOrder::ASC->value,
            $query->limit,
            $query->offset,
        );
    }

    public function getCommentCountForUser(User $user, CommentQuery $query): int
    {
        if (null !== $query->taskId) {
            $task = $this->taskRepository->findById($query->taskId);
            if (!$task) {
                throw new NotFoundException('Task not found');
            }
        }

        $userFilter = $this->userFilterResolver->resolve($user);

        return $this->commentRepository->countByFilters($userFilter, $query->taskId, $query->q);
    }

    public function createComment(CreateCommentRequest $dto, User $user): Comment
    {
        $comment = new Comment();
        $this->hydrateForCreate($comment, $dto, $user);
        $this->commentRepository->save($comment);

        return $comment;
    }

    public function updateComment(Comment $comment, UpdateCommentRequest $dto): Comment
    {
        $this->hydrateForUpdate($comment, $dto);
        $this->commentRepository->save($comment);

        return $comment;
    }

    public function deleteComment(Comment $comment): void
    {
        $this->commentRepository->remove($comment);
    }

    private function hydrateForCreate(Comment $comment, CreateCommentRequest $dto, User $user): void
    {
        $comment->setText($dto->text);

        if (null === $dto->taskId) {
            throw new ValidationException('Task is required');
        }
        if (-1 === $dto->taskId) {
            throw new ValidationException('Task id must be an integer');
        }
        $task = $this->taskRepository->findById($dto->taskId);
        if (!$task) {
            throw new NotFoundException('Task not found');
        }
        $comment->setTask($task);
        $comment->setUser($user);
    }

    private function hydrateForUpdate(Comment $comment, UpdateCommentRequest $dto): void
    {
        if (null !== $dto->text) {
            $comment->setText($dto->text);
        }
    }
}
