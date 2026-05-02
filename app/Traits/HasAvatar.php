<?php

namespace App\Traits;

trait HasAvatar
{
    /**
     * Get the avatar URL with fallback to default avatar.
     */
    public function getAvatarAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        return asset('frontend/assets/images/default_avatar.png');
    }

    /**
     * Get the avatar URL for display purposes.
     * This method can be used in views as an alternative to the accessor.
     */
    public function getAvatarUrl()
    {
        return $this->avatar ?? asset('frontend/assets/images/default_avatar.png');
    }

    /**
     * Check if the user has a custom avatar uploaded.
     */
    public function hasCustomAvatar()
    {
        return !empty($this->attributes['avatar']);
    }

    /**
     * Get the default avatar URL.
     */
    public static function getDefaultAvatarUrl()
    {
        return asset('frontend/assets/images/default_avatar.png');
    }
}
