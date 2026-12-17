<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RegistrationTest extends TestCase
{
    public function testReadsParticipantNameFromJson(): void
    {
        self::assertSame('Ada', (new Registration())->participant('{"name":"Ada"}'));
    }

    #[DataProvider('invalidRegistrations')]
    public function testRejectsInvalidRegistration(string $json): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Registration())->participant($json);
    }

    /** @return iterable<string, array{string}> */
    public static function invalidRegistrations(): iterable
    {
        yield 'malformed JSON' => ['{'];
        yield 'null' => ['null'];
        yield 'missing name' => ['{}'];
        yield 'numeric name' => ['{"name":42}'];
    }

    public function testFormatsCourseDateWithLeadingZeros(): void
    {
        self::assertSame('02.01.2026', (new Registration())->courseDate('2026-01-02'));
    }

    public function testAcceptsLeapDayInLeapYear(): void
    {
        self::assertSame('29.02.2024', (new Registration())->courseDate('2024-02-29'));
    }

    #[DataProvider('invalidCourseDates')]
    public function testRejectsInvalidCourseDate(string $date): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Registration())->courseDate($date);
    }

    /** @return iterable<string, array{string}> */
    public static function invalidCourseDates(): iterable
    {
        yield 'relative date' => ['morgen'];
        yield 'leap day in common year' => ['2026-02-29'];
        yield 'missing leading zeros' => ['2026-1-2'];
        yield 'null byte' => ["2026-01-02\0"];
    }

    public function testFirstWaitingListEntryHasIndexZero(): void
    {
        self::assertSame(0, (new Registration())->waitingListIndex('Ada', ['Ada', 'Linus']));
    }

    public function testFindsFirstMatchingWaitingListEntry(): void
    {
        self::assertSame(1, (new Registration())->waitingListIndex('Ada', ['Linus', 'Ada', 'Ada']));
    }

    public function testReportsMissingWaitingListEntry(): void
    {
        $this->expectException(OutOfBoundsException::class);

        (new Registration())->waitingListIndex('Ada', ['Linus']);
    }

    #[DataProvider('statusLabels')]
    public function testDisplaysStatusLabel(Status $status, string $label): void
    {
        self::assertSame($label, (new Registration())->statusLabel($status));
    }

    /** @return iterable<string, array{Status, string}> */
    public static function statusLabels(): iterable
    {
        yield 'confirmed' => [Status::Confirmed, 'Angemeldet'];
        yield 'waiting' => [Status::Waiting, 'Auf der Warteliste'];
        yield 'cancelled' => [Status::Cancelled, 'Storniert'];
    }
}
