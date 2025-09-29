<?php
namespace App\Domain\Entity\Client;

use App\Infrastructure\Repository\ClientRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Table(name: "clients")]
#[ORM\Entity(repositoryClass: ClientRepository::class)]
class Client
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 255)]
    private string $name;

    #[ORM\Column(type: "integer")]
    private int $age;

    #[ORM\Column(type: "string", length: 10)]
    private string $region; // PR, BR, OS, etc.

    #[ORM\Column(type: "float")]
    private float $income;

    #[ORM\Column(type: "integer")]
    private int $score;

    #[ORM\Column(type: "string", unique: true, length: 50)]
    private string $pin;

    #[ORM\Column(type: "string", length: 255)]
    private string $email;

    #[ORM\Column(type: "string", length: 50)]
    private string $phone;

    public function __construct(
        string $name,
        int $age,
        string $region,
        float $income,
        int $score,
        string $pin,
        string $email,
        string $phone
    ) {
        $this->name = $name;
        $this->age = $age;
        $this->region = $region;
        $this->income = $income;
        $this->score = $score;
        $this->pin = $pin;
        $this->email = $email;
        $this->phone = $phone;
    }

    // getters/setters (add as needed)
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getAge(): int { return $this->age; }
    public function getRegion(): string { return $this->region; }
    public function getIncome(): float { return $this->income; }
    public function getScore(): int { return $this->score; }
    public function getPin(): string { return $this->pin; }
    public function getEmail(): string { return $this->email; }
    public function getPhone(): string { return $this->phone; }
}
