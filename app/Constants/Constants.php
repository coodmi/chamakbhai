<?php

namespace App\Constants;

class Constants
{
    const ISACTIVE = 1;
    const INACTIVE = 0;
    const TRAINER = 1;
    const SUPPORT_TRAINER = 0;
    const LIVE_COURSE = 'live';
    const RECORDED_COURSE = 'recorded';

    const ACTIVE = self::ISACTIVE ? self::INACTIVE : self::ISACTIVE;

    const DEFAULT_IMAGE_PATH = '/frontend/assets/images/default_avatar.png';
    const DEFAULT_JOB_IMAGE_PATH = '/frontend/assets/images/job.png';

}
