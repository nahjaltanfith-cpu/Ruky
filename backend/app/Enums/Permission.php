<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Every permission the CMS checks. Policies refer to these cases only,
 * never to raw strings.
 */
enum Permission: string
{
    case PagesView = 'pages.view';
    case PagesCreate = 'pages.create';
    case PagesUpdate = 'pages.update';
    case PagesDelete = 'pages.delete';
    case PagesPublish = 'pages.publish';

    case PostsView = 'posts.view';
    case PostsCreate = 'posts.create';
    case PostsUpdateOwn = 'posts.update.own';
    case PostsUpdateAny = 'posts.update.any';
    case PostsDeleteOwn = 'posts.delete.own';
    case PostsDeleteAny = 'posts.delete.any';
    case PostsPublish = 'posts.publish';

    case CategoriesManage = 'categories.manage';

    case MediaView = 'media.view';
    case MediaUpload = 'media.upload';
    case MediaDeleteAny = 'media.delete.any';

    case MessagesView = 'messages.view';
    case MessagesDelete = 'messages.delete';

    case ContentManage = 'content.manage';

    case SettingsManage = 'settings.manage';
    case UsersManage = 'users.manage';
    case AuditView = 'audit.view';
}
