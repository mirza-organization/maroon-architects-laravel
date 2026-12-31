<?php

namespace App\Enums;

enum ProjectTypesEnum: string
{
    case House = 'House';
    case Renovation = 'Renovation';
    case Office = 'Office';
    case ShopOrRestaurant = 'Shop or Restaurant';
    case Other = 'Other';
}
