<?php

namespace App\Tests\Entity;

use App\Entity\InternshipDate;
use App\Entity\InternshipSession;
use App\Entity\Level;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class InternshipSessionTest extends KernelTestCase
{
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->em = static::getContainer()->get(EntityManagerInterface::class);
        $this->em->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->em->rollback();
        $this->em->close();
        parent::tearDown();
    }

    public function testSessionGroupsLevelsAndDates(): void
    {
        $session = (new InternshipSession())
            ->setSchoolYear('2025-2026');
        $level = (new Level())
            ->setLevelCode('BTS-SIO-1')
            ->setLevelName('BTS SIO 1re année');
        $session->addLevel($level);
        $session->addInternshipDate((new InternshipDate())
            ->setStartDate(new \DateTimeImmutable('2026-01-05'))
            ->setEndDate(new \DateTimeImmutable('2026-02-06')));

        $this->em->persist($level);
        $this->em->persist($session);
        $this->em->flush();
        $sessionId = $session->getId();

        self::assertSame($session, $level->getInternshipSession());
        self::assertCount(1, $session->getInternshipDates());
        self::assertSame($session, $session->getInternshipDates()->first()->getInternshipSession());

        $session->removeInternshipDate($session->getInternshipDates()->first());
        $this->em->flush();

        $this->em->clear();

        $reloaded = $this->em->find(InternshipSession::class, $sessionId);
        self::assertNotNull($reloaded);
        self::assertSame('2025-2026', $reloaded->getSchoolYear());
        self::assertCount(1, $reloaded->getLevels());
        self::assertCount(0, $reloaded->getInternshipDates());
    }
}
