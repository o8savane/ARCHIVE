<?php

namespace App\Enums;

enum UserStatus: string
{
    case Admin = 'admin';
    case User = 'user';
    case Operateur = 'operateur';
    case Client = 'client';
    
}
