<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('initiales', [$this, 'initiales']),
            new TwigFilter('tel', [$this, 'tel'], ['is_safe' => ['html']]),
        ];
    }

    public function initiales(array $personne): string
    {
        return strtoupper(
            substr($personne['prenom'], 0, 1) . '. ' .
            substr($personne['nom'], 0, 1) . '.'
        );
    }
    public function tel(string $numero): string
{
    $numeroLien = str_replace(' ', '', $numero);

    $numeroEchappe = htmlspecialchars($numero, ENT_QUOTES, 'UTF-8');
    $lienEchappe = htmlspecialchars($numeroLien, ENT_QUOTES, 'UTF-8');

    return '<a href="tel:' . $lienEchappe . '">' . $numeroEchappe . '</a>';
}
}