<?php

namespace Blog\Core;

use Blog\Models\UserModel;

class AvatarHelper
{
    public const VARIANTS = ['v1', 'v2', 'v3', 'v4', 'v5', 'v6', 'v7', 'v8'];

    public static function src(UserModel $user): string
    {
        if ($user->getAvatar()) {
            return ROOT . 'src/public/avatars/' . $user->getAvatar();
        }
        return self::generate($user->getAvatarStyle() ?? 'v1');
    }

    public static function generate(string $seed): string
    {
        return 'https://api.dicebear.com/9.x/thumbs/svg?seed=' . urlencode($seed);
    }

    public static function fromRaw(?string $avatar, ?string $avatarStyle): string
    {
        if ($avatar) {
            return ROOT . 'src/public/avatars/' . $avatar;
        }
        return self::generate($avatarStyle ?? 'v1');
    }
}
