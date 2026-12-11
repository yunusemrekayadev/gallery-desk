<?php

return [
    'required' => ':Attribute alanı zorunludur.',
    'string' => ':Attribute metin olmalıdır.',
    'email' => 'Geçerli bir e-posta adresi girin.',
    'unique' => 'Bu :attribute zaten kullanılıyor.',
    'regex' => ':Attribute için küçük harf, rakam ve kısa çizgi kullanın.',
    'date_format' => ':Attribute için geçerli bir tarih girin.',
    'after_or_equal' => ':Attribute, :date ile aynı gün veya daha sonra olmalıdır.',
    'integer' => ':Attribute tam sayı olmalıdır.',
    'between' => ['numeric' => ':Attribute :min ile :max arasında olmalıdır.'],
    'max' => ['string' => ':Attribute en fazla :max karakter olabilir.', 'file' => ':Attribute en fazla :max KB olabilir.'],
    'image' => ':Attribute geçerli bir görsel dosyası olmalıdır.',
    'mimes' => ':Attribute şu biçimlerden birinde olmalıdır: :values.',
    'dimensions' => ':Attribute boyutları geçerli değil.',
    'uploaded' => ':Attribute yüklenemedi.',
    'boolean' => ':Attribute geçerli bir değer olmalıdır.',
    'attributes' => ['email' => 'e-posta adresi', 'password' => 'parola', 'published' => 'yayın durumu'],
];
