<?php

namespace App\Application\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class ClientInput
{
    #[Assert\NotBlank]
    public string $name;

    #[Assert\GreaterThanOrEqual(18)]
    #[Assert\LessThanOrEqual(60)]
    public int $age;

    #[Assert\Choice(choices: ['PR', 'BR', 'OS'], message: 'Регион должен быть PR, BR или OS')]
    public string $region;

    #[Assert\PositiveOrZero]
    public float $income;

    #[Assert\GreaterThan(0)]
    public int $score;

    #[Assert\NotBlank]
    public string $pin;

    #[Assert\Email]
    public string $email;

    #[Assert\NotBlank]
    public string $phone;
}
