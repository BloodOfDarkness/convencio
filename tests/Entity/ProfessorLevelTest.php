<?php

namespace App\Tests\Entity;

use App\Entity\Level;
use App\Entity\Professor;
use App\Entity\ProfessorLevel;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ProfessorLevelTest extends KernelTestCase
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

    public function testProfessorLevelLinksProfessorAndLevelWithReferentFlag(): void
    {
        $level = (new Level())
            ->setLevelCode('BTS-SIO-1')
            ->setLevelName('BTS SIO 1re année');
        $professor = new Professor();
        $professor->setEmail('prof@example.com')
            ->setName('Doe')
            ->setPassword('hashed');

        $referentLink = (new ProfessorLevel())
            ->setLevel($level)
            ->setReferent(true);
        $professor->addProfessorLevel($referentLink);

        $otherProfessor = new Professor();
        $otherProfessor->setEmail('other@example.com')
            ->setName('Smith')
            ->setPassword('hashed');
        $level->addProfessorLevel((new ProfessorLevel())
            ->setProfessor($otherProfessor)
            ->setReferent(false));

        $this->em->persist($level);
        $this->em->persist($professor);
        $this->em->persist($otherProfessor);
        $this->em->flush();

        $linkId = $referentLink->getId();
        $this->em->clear();

        $link = $this->em->find(ProfessorLevel::class, $linkId);
        self::assertNotNull($link);
        self::assertTrue($link->isReferent());
        self::assertSame('prof@example.com', $link->getProfessor()->getEmail());
        self::assertSame('BTS-SIO-1', $link->getLevel()->getLevelCode());
        self::assertCount(1, $link->getProfessor()->getProfessorLevels());
        self::assertCount(2, $link->getLevel()->getProfessorLevels());
    }
}
