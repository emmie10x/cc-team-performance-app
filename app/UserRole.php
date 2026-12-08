<?php

namespace App;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case MIS = 'mis';
    case QA = 'qa';
    case COUNSELLOR = 'counsellor';
}