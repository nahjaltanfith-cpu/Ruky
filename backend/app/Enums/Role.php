<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * CMS roles. SuperAdmin bypasses every check through Gate::before;
 * the other roles get the permissions listed in permissions().
 */
enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Editor = 'editor';
    case Author = 'author';

    /** @return list<Permission> */
    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdmin, self::Admin => Permission::cases(),
            self::Editor => [
                Permission::PagesView, Permission::PagesCreate, Permission::PagesUpdate,
                Permission::PagesDelete, Permission::PagesPublish,
                Permission::PostsView, Permission::PostsCreate, Permission::PostsUpdateAny,
                Permission::PostsDeleteAny, Permission::PostsPublish,
                Permission::CategoriesManage,
                Permission::MediaView, Permission::MediaUpload, Permission::MediaDeleteAny,
                Permission::MessagesView,
                Permission::ContentManage,
            ],
            self::Author => [
                Permission::PostsView, Permission::PostsCreate,
                Permission::PostsUpdateOwn, Permission::PostsDeleteOwn,
                Permission::MediaView, Permission::MediaUpload,
            ],
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
