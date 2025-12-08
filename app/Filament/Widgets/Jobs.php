<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class Jobs extends ChartWidget
{
    protected ?string $heading = 'Jobs';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
