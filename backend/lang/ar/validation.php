<?php

declare(strict_types=1);

/*
| Arabic validation messages (APP_LOCALE=ar): the contact form, the dashboard's users and settings.
| Rules not listed here fall back to English (APP_FALLBACK_LOCALE).
*/

return [
    'accepted' => 'يجب قبول :attribute.',
    'array' => 'صيغة :attribute غير صحيحة.',
    'between' => [
        'numeric' => ':attribute بين :min و:max.',
        'string' => ':attribute بين :min و:max حرفًا.',
        'array' => ':attribute بين :min و:max عناصر.',
        'file' => 'حجم :attribute بين :min و:max كيلوبايت.',
    ],
    'boolean' => 'قيمة :attribute غير صحيحة.',
    'confirmed' => 'تأكيد :attribute لا يطابق.',
    'current_password' => 'كلمة المرور الحالية غير صحيحة.',
    'date' => ':attribute ليس تاريخًا صحيحًا.',
    'different' => ':attribute الجديدة يجب أن تختلف عن الحالية.',
    'distinct' => ':attribute مكرر.',
    'email' => 'اكتب :attribute بصيغة صحيحة، مثل name@example.com.',
    'enum' => 'قيمة :attribute غير صحيحة.',
    'exists' => ':attribute غير موجود.',
    'file' => ':attribute يجب أن يكون ملفًا.',
    'image' => ':attribute يجب أن يكون صورة.',
    'in' => 'قيمة :attribute غير صحيحة.',
    'integer' => ':attribute يجب أن يكون رقمًا صحيحًا.',
    'max' => [
        'numeric' => ':attribute لا يزيد على :max.',
        'string' => ':attribute لا يزيد على :max حرفًا.',
        'array' => ':attribute لا يزيد على :max عناصر.',
        'file' => 'حجم :attribute لا يزيد على :max كيلوبايت.',
    ],
    'mimes' => ':attribute يجب أن يكون من نوع: :values.',
    'mimetypes' => ':attribute يجب أن يكون من نوع: :values.',
    'min' => [
        'numeric' => ':attribute لا يقل عن :min.',
        'string' => ':attribute لا يقل عن :min أحرف.',
        'array' => ':attribute لا يقل عن :min عناصر.',
        'file' => 'حجم :attribute لا يقل عن :min كيلوبايت.',
    ],
    'numeric' => ':attribute يجب أن يكون رقمًا.',
    'present' => ':attribute مطلوب.',
    'prohibited' => 'تعذّر إرسال الطلب.',
    'regex' => 'صيغة :attribute غير صحيحة.',
    'required' => ':attribute مطلوب.',
    'size' => [
        'numeric' => ':attribute يجب أن يكون :size.',
        'string' => ':attribute يجب أن يكون :size حرفًا.',
        'array' => ':attribute يجب أن يحتوي على :size عناصر.',
        'file' => 'حجم :attribute يجب أن يكون :size كيلوبايت.',
    ],
    'string' => ':attribute يجب أن يكون نصًا.',
    'unique' => ':attribute مستخدم من قبل.',
    'url' => 'اكتب :attribute رابطًا صحيحًا يبدأ بـ https://.',

    'password' => [
        'letters' => 'كلمة المرور يجب أن تحتوي على حرف واحد على الأقل.',
        'mixed' => 'كلمة المرور يجب أن تحتوي على حرف كبير وحرف صغير.',
        'numbers' => 'كلمة المرور يجب أن تحتوي على رقم واحد على الأقل.',
        'symbols' => 'كلمة المرور يجب أن تحتوي على رمز واحد على الأقل.',
        'uncompromised' => 'كلمة المرور هذه ظهرت في تسريبات بيانات، فاختر غيرها.',
    ],

    'attributes' => [
        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'subject' => 'الموضوع',
        'message' => 'الرسالة',
        'password' => 'كلمة المرور',
        'current_password' => 'كلمة المرور الحالية',
        'status' => 'الحالة',
        'roles' => 'الصلاحية',
        'roles.*' => 'الصلاحية',
        'settings' => 'الإعدادات',
        'alt_text' => 'النص البديل',
        'file' => 'الملف',
    ],
];
