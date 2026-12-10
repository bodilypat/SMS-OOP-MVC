<?php
declare(strict_types=1);

/**
 * Represents an activity log entry in the system.
 */
class ActivityLog implements JsonSerializable
{
    private ?int $id = null;
    private ?string $activity = null;
    private ?string $activityDate = null;

    public function __construct(
        ?int $id = null,
        ?string $activity = null,
        ?string $activityDate = null
    ) {
        $this->setId($id);
        $this->setActivity($activity);
        $this->setActivityDate($activityDate);
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'activity' => $this->activity,
            'activityDate' => $this->activityDate,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id !== null && $id > 0 ? $id : null;
    }

    public function getActivity(): ?string
    {
        return $this->activity;
    }

    public function setActivity(?string $activity): void
    {
        $activity = $activity !== null ? trim($activity) : null;
        $this->activity = $activity !== null && $activity !== '' ? $activity : null;
    }

    public function getActivityDate(): ?string
    {
        return $this->activityDate;
    }

    public function setActivityDate(?string $activityDate): void
    {
        $activityDate = $activityDate !== null ? trim($activityDate) : null;

        if ($activityDate === null || $activityDate === '') {
            $this->activityDate = null;
            return;
        }

        try {
            new DateTimeImmutable($activityDate);
            $dateErrors = DateTimeImmutable::getLastErrors();
            $this->activityDate = $dateErrors === false
                || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0)
                ? $activityDate
                : null;
        } catch (\Exception $exception) {
            $this->activityDate = null;
        }
    }
}