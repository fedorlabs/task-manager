<?php

declare(strict_types=1);

namespace App\Application\Dto\Query;

use App\Application\Service\QueryParamResolver;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Validator\Constraints as Assert;

class TaskQuery
{
    #[Assert\Range(min: 1, max: 200)]
    public int $limit = 100;

    #[Assert\Range(min: 0)]
    public int $offset = 0;

    #[Assert\Positive]
    public ?int $columnId = null;

    #[Assert\Positive]
    public ?int $statusId = null;

    #[Assert\Choice(choices: ['id', 'title', 'createdAt', 'updatedAt', 'dueDate', 'sortOrder'])]
    public ?string $sort = null;

    #[Assert\Choice(choices: ['asc', 'desc'])]
    public ?string $order = null;

    #[Assert\Length(max: 100)]
    public ?string $q = null;

    public static function fromRequest(Request $request, QueryParamResolver $resolver): self
    {
        $dto = new self();
        $dto->limit = $resolver->getLimit($request);
        $dto->offset = $resolver->getOffset($request);
        $dto->columnId = $resolver->getOptionalPositiveInt($request, 'columnId');
        $dto->statusId = $resolver->getOptionalPositiveInt($request, 'statusId');
        $dto->sort = self::normalizeString($request->query->get('sort'));
        $dto->order = self::normalizeOrder($request->query->get('order'), $dto->sort);
        $dto->q = self::normalizeString($request->query->get('q'));

        return $dto;
    }

    private static function normalizeString(string|int|float|null $value): ?string
    {
        if (null === $value) {
            return null;
        }
        $value = trim((string) $value);

        return '' === $value ? null : $value;
    }

    private static function normalizeOrder(string|int|float|null $value, ?string $sort): ?string
    {
        if (null === $value || '' === $value) {
            return $sort ? 'asc' : null;
        }

        return strtolower((string) $value);
    }
}
