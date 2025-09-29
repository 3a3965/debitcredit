<?php
namespace App\Domain\Entity\Loan;

use App\Infrastructure\Repository\LoanRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Domain\Entity\Client\Client;

#[ORM\Table(name: "loans")]
#[ORM\Entity(repositoryClass: LoanRepository::class)]
class Loan
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type:"integer")]
    private ?int $id = null;

    #[ORM\Column(type:"string", length:255)]
    private string $name;

    #[ORM\Column(type:"float")]
    private float $amount;

    #[ORM\Column(type:"float")]
    private float $rate; // percent, e.g., 10.0 for 10%

    #[ORM\Column(type:"date")]
    private \DateTimeInterface $startDate;

    #[ORM\Column(type:"date")]
    private \DateTimeInterface $endDate;

    #[ORM\ManyToOne(targetEntity: Client::class)]
    #[ORM\JoinColumn(nullable:false)]
    private Client $client;

    public function __construct(string $name, float $amount, float $rate, \DateTimeInterface $startDate, \DateTimeInterface $endDate, Client $client)
    {
        $this->name = $name;
        $this->amount = $amount;
        $this->rate = $rate;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->client = $client;
    }

    public function getId(): ?int { return $this->id; }
    public function getRate(): float { return $this->rate; }
    public function setRate(float $rate): void { $this->rate = $rate; }
}
