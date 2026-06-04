<?php

namespace App\Http\Resources;

use App\Enums\ActiveStatusEnum;

trait ConvertActiveStatus
{
    private function convertActiveStatus(ActiveStatusEnum $status): array
    {
        return [
            'label' => $status->label(),
            'value' => $status->value,
            'color' => match ($status) {
                ActiveStatusEnum::Enabled => '#009c90',
                ActiveStatusEnum::Disabled => '#d9012a',
            },
        ];
    }
}
