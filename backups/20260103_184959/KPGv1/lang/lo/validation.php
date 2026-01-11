<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'ຟີວ :attribute ຕ້ອງໄດ້ຮັບການຍອມຮັບ.',
    'accepted_if' => 'ຟີວ :attribute ຕ້ອງໄດ້ຮັບການຍອມຮັບເມື່ອ :other ແມ່ນ :value.',
    'active_url' => 'ຟີວ :attribute ຕ້ອງເປັນ URL ທີ່ຖືກຕ້ອງ.',
    'after' => 'ຟີວ :attribute ຕ້ອງເປັນວັນທີ່ຫຼັງຈາກ :date.',
    'after_or_equal' => 'ຟີວ :attribute ຕ້ອງເປັນວັນທີ່ຫຼັງຈາກຫຼືເທົ່າກັບ :date.',
    'alpha' => 'ຟີວ :attribute ຕ້ອງມີພຽງແຕ່ຕົວອັກສອນເທົ່ານັ້ນ.',
    'alpha_dash' => 'ຟີວ :attribute ຕ້ອງມີພຽງແຕ່ຕົວອັກສອນ, ຕົວເລກ, ຂີດ, ແລະ ຂີດກ້ອງເທົ່ານັ້ນ.',
    'alpha_num' => 'ຟີວ :attribute ຕ້ອງມີພຽງແຕ່ຕົວອັກສອນ ແລະ ຕົວເລກເທົ່ານັ້ນ.',
    'array' => 'ຟີວ :attribute ຕ້ອງເປັນ array.',
    'ascii' => 'ຟີວ :attribute ຕ້ອງມີພຽງແຕ່ຕົວອັກສອນ ແລະ ສັນຍາລັກທີ່ເປັນໄບຕ໌ດຽວເທົ່ານັ້ນ.',
    'before' => 'ຟີວ :attribute ຕ້ອງເປັນວັນທີ່ກ່ອນ :date.',
    'before_or_equal' => 'ຟີວ :attribute ຕ້ອງເປັນວັນທີ່ກ່ອນຫຼືເທົ່າກັບ :date.',
    'between' => [
        'array' => 'ຟີວ :attribute ຕ້ອງມີລະຫວ່າງ :min ແລະ :max ລາຍການ.',
        'file' => 'ຟີວ :attribute ຕ້ອງມີຂະໜາດລະຫວ່າງ :min ແລະ :max ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງຢູ່ລະຫວ່າງ :min ແລະ :max.',
        'string' => 'ຟີວ :attribute ຕ້ອງມີລະຫວ່າງ :min ແລະ :max ຕົວອັກສອນ.',
    ],
    'boolean' => 'ຟີວ :attribute ຕ້ອງເປັນ true ຫຼື false.',
    'can' => 'ຟີວ :attribute ມີຄ່າທີ່ບໍ່ໄດ້ຮັບອະນຸຍາດ.',
    'confirmed' => 'ການຢືນຢັນຟີວ :attribute ບໍ່ກົງກັນ.',
    'contains' => 'ຟີວ :attribute ບໍ່ມີຄ່າທີ່ຕ້ອງການ.',
    'current_password' => 'ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ.',
    'date' => 'ຟີວ :attribute ຕ້ອງເປັນວັນທີ່ທີ່ຖືກຕ້ອງ.',
    'date_equals' => 'ຟີວ :attribute ຕ້ອງເປັນວັນທີ່ທີ່ເທົ່າກັບ :date.',
    'date_format' => 'ຟີວ :attribute ບໍ່ກົງກັບຮູບແບບ :format.',
    'decimal' => 'ຟີວ :attribute ຕ້ອງມີ :decimal ຕຳແໜ່ງທົດສະນິຍົມ.',
    'declined' => 'ຟີວ :attribute ຕ້ອງຖືກປະຕິເສດ.',
    'declined_if' => 'ຟີວ :attribute ຕ້ອງຖືກປະຕິເສດເມື່ອ :other ແມ່ນ :value.',
    'different' => 'ຟີວ :attribute ແລະ :other ຕ້ອງແຕກຕ່າງກັນ.',
    'digits' => 'ຟີວ :attribute ຕ້ອງເປັນ :digits ຫຼັກ.',
    'digits_between' => 'ຟີວ :attribute ຕ້ອງຢູ່ລະຫວ່າງ :min ແລະ :max ຫຼັກ.',
    'dimensions' => 'ຟີວ :attribute ມີຂະໜາດຮູບພາບທີ່ບໍ່ຖືກຕ້ອງ.',
    'distinct' => 'ຟີວ :attribute ມີຄ່າທີ່ຊ້ຳກັນ.',
    'doesnt_end_with' => 'ຟີວ :attribute ບໍ່ຄວນລົງທ້າຍດ້ວຍຫນຶ່ງໃນ: :values.',
    'doesnt_start_with' => 'ຟີວ :attribute ບໍ່ຄວນເລີ່ມຕົ້ນດ້ວຍຫນຶ່ງໃນ: :values.',
    'email' => 'ຟີວ :attribute ຕ້ອງເປັນທີ່ຢູ່ອີເມວທີ່ຖືກຕ້ອງ.',
    'ends_with' => 'ຟີວ :attribute ຕ້ອງລົງທ້າຍດ້ວຍຫນຶ່ງໃນ: :values.',
    'enum' => ':attribute ທີ່ເລືອກບໍ່ຖືກຕ້ອງ.',
    'exists' => ':attribute ທີ່ເລືອກບໍ່ຖືກຕ້ອງ.',
    'extensions' => 'ຟີວ :attribute ຕ້ອງມີນາມສະກຸນໃດໜຶ່ງຕໍ່ໄປນີ້: :values.',
    'file' => 'ຟີວ :attribute ຕ້ອງເປັນໄຟລ໌.',
    'filled' => 'ຟີວ :attribute ຕ້ອງມີຄ່າ.',
    'gt' => [
        'array' => 'ຟີວ :attribute ຕ້ອງມີຫຼາຍກວ່າ :value ລາຍການ.',
        'file' => 'ຟີວ :attribute ຕ້ອງໃຫຍ່ກວ່າ :value ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງໃຫຍ່ກວ່າ :value.',
        'string' => 'ຟີວ :attribute ຕ້ອງມີຫຼາຍກວ່າ :value ຕົວອັກສອນ.',
    ],
    'gte' => [
        'array' => 'ຟີວ :attribute ຕ້ອງມີ :value ລາຍການຫຼືຫຼາຍກວ່າ.',
        'file' => 'ຟີວ :attribute ຕ້ອງໃຫຍ່ກວ່າຫຼືເທົ່າກັບ :value ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງໃຫຍ່ກວ່າຫຼືເທົ່າກັບ :value.',
        'string' => 'ຟີວ :attribute ຕ້ອງມີ :value ຕົວອັກສອນຫຼືຫຼາຍກວ່າ.',
    ],
    'hex_color' => 'ຟີວ :attribute ຕ້ອງເປັນສີຮູບແບບຫົກຖານທີ່ຖືກຕ້ອງ.',
    'image' => 'ຟີວ :attribute ຕ້ອງເປັນຮູບພາບ.',
    'in' => ':attribute ທີ່ເລືອກບໍ່ຖືກຕ້ອງ.',
    'in_array' => 'ຟີວ :attribute ບໍ່ມີຢູ່ໃນ :other.',
    'integer' => 'ຟີວ :attribute ຕ້ອງເປັນຈຳນວນເຕັມ.',
    'ip' => 'ຟີວ :attribute ຕ້ອງເປັນທີ່ຢູ່ IP ທີ່ຖືກຕ້ອງ.',
    'ipv4' => 'ຟີວ :attribute ຕ້ອງເປັນທີ່ຢູ່ IPv4 ທີ່ຖືກຕ້ອງ.',
    'ipv6' => 'ຟີວ :attribute ຕ້ອງເປັນທີ່ຢູ່ IPv6 ທີ່ຖືກຕ້ອງ.',
    'json' => 'ຟີວ :attribute ຕ້ອງເປັນສະຕິງ JSON ທີ່ຖືກຕ້ອງ.',
    'list' => 'ຟີວ :attribute ຕ້ອງເປັນລາຍການ.',
    'lowercase' => 'ຟີວ :attribute ຕ້ອງເປັນຕົວພິມນ້ອຍ.',
    'lt' => [
        'array' => 'ຟີວ :attribute ຕ້ອງມີນ້ອຍກວ່າ :value ລາຍການ.',
        'file' => 'ຟີວ :attribute ຕ້ອງນ້ອຍກວ່າ :value ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງນ້ອຍກວ່າ :value.',
        'string' => 'ຟີວ :attribute ຕ້ອງມີນ້ອຍກວ່າ :value ຕົວອັກສອນ.',
    ],
    'lte' => [
        'array' => 'ຟີວ :attribute ຕ້ອງບໍ່ມີຫຼາຍກວ່າ :value ລາຍການ.',
        'file' => 'ຟີວ :attribute ຕ້ອງນ້ອຍກວ່າຫຼືເທົ່າກັບ :value ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງນ້ອຍກວ່າຫຼືເທົ່າກັບ :value.',
        'string' => 'ຟີວ :attribute ຕ້ອງມີນ້ອຍກວ່າຫຼືເທົ່າກັບ :value ຕົວອັກສອນ.',
    ],
    'mac_address' => 'ຟີວ :attribute ຕ້ອງເປັນທີ່ຢູ່ MAC ທີ່ຖືກຕ້ອງ.',
    'max' => [
        'array' => 'ຟີວ :attribute ຕ້ອງບໍ່ມີຫຼາຍກວ່າ :max ລາຍການ.',
        'file' => 'ຟີວ :attribute ຕ້ອງບໍ່ໃຫຍ່ກວ່າ :max ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງບໍ່ໃຫຍ່ກວ່າ :max.',
        'string' => 'ຟີວ :attribute ຕ້ອງບໍ່ເກີນ :max ຕົວອັກສອນ.',
    ],
    'max_digits' => 'ຟີວ :attribute ຕ້ອງບໍ່ເກີນ :max ຫຼັກ.',
    'mimes' => 'ຟີວ :attribute ຕ້ອງເປັນໄຟລ໌ປະເພດ: :values.',
    'mimetypes' => 'ຟີວ :attribute ຕ້ອງເປັນໄຟລ໌ປະເພດ: :values.',
    'min' => [
        'array' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍ :min ລາຍການ.',
        'file' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍ :min ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍ :min.',
        'string' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍ :min ຕົວອັກສອນ.',
    ],
    'min_digits' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍ :min ຫຼັກ.',
    'missing' => 'ຟີວ :attribute ຕ້ອງຂາດຫາຍໄປ.',
    'missing_if' => 'ຟີວ :attribute ຕ້ອງຂາດຫາຍໄປເມື່ອ :other ແມ່ນ :value.',
    'missing_unless' => 'ຟີວ :attribute ຕ້ອງຂາດຫາຍໄປເວັ້ນແຕ່ :other ແມ່ນ :value.',
    'missing_with' => 'ຟີວ :attribute ຕ້ອງຂາດຫາຍໄປເມື່ອ :values ມີຢູ່.',
    'missing_with_all' => 'ຟີວ :attribute ຕ້ອງຂາດຫາຍໄປເມື່ອ :values ມີຢູ່.',
    'multiple_of' => 'ຟີວ :attribute ຕ້ອງເປັນຕົວຄູນຂອງ :value.',
    'not_in' => ':attribute ທີ່ເລືອກບໍ່ຖືກຕ້ອງ.',
    'not_regex' => 'ຮູບແບບຟີວ :attribute ບໍ່ຖືກຕ້ອງ.',
    'numeric' => 'ຟີວ :attribute ຕ້ອງເປັນຕົວເລກ.',
    'password' => [
        'letters' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍໜຶ່ງຕົວອັກສອນ.',
        'mixed' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍໜຶ່ງຕົວພິມໃຫຍ່ແລະໜຶ່ງຕົວພິມນ້ອຍ.',
        'numbers' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍໜຶ່ງຕົວເລກ.',
        'symbols' => 'ຟີວ :attribute ຕ້ອງມີຢ່າງນ້ອຍໜຶ່ງສັນຍາລັກ.',
        'uncompromised' => ':attribute ທີ່ໃຫ້ມານັ້ນປາກົດໃນການລົ່ວໄຫຼຂໍ້ມູນ. ກະລຸນາເລືອກ :attribute ອື່ນ.',
    ],
    'present' => 'ຟີວ :attribute ຕ້ອງມີຢູ່.',
    'present_if' => 'ຟີວ :attribute ຕ້ອງມີຢູ່ເມື່ອ :other ແມ່ນ :value.',
    'present_unless' => 'ຟີວ :attribute ຕ້ອງມີຢູ່ເວັ້ນແຕ່ :other ແມ່ນ :value.',
    'present_with' => 'ຟີວ :attribute ຕ້ອງມີຢູ່ເມື່ອ :values ມີຢູ່.',
    'present_with_all' => 'ຟີວ :attribute ຕ້ອງມີຢູ່ເມື່ອ :values ມີຢູ່.',
    'prohibited' => 'ຟີວ :attribute ຖືກຫ້າມ.',
    'prohibited_if' => 'ຟີວ :attribute ຖືກຫ້າມເມື່ອ :other ແມ່ນ :value.',
    'prohibited_unless' => 'ຟີວ :attribute ຖືກຫ້າມເວັ້ນແຕ່ :other ຢູ່ໃນ :values.',
    'prohibits' => 'ຟີວ :attribute ຫ້າມ :other ຈາກການມີຢູ່.',
    'regex' => 'ຮູບແບບຟີວ :attribute ບໍ່ຖືກຕ້ອງ.',
    'required' => 'ຟີວ :attribute ແມ່ນຈຳເປັນ.',
    'required_array_keys' => 'ຟີວ :attribute ຕ້ອງມີລາຍການສຳລັບ: :values.',
    'required_if' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເມື່ອ :other ແມ່ນ :value.',
    'required_if_accepted' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເມື່ອ :other ໄດ້ຮັບການຍອມຮັບ.',
    'required_if_declined' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເມື່ອ :other ຖືກປະຕິເສດ.',
    'required_unless' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເວັ້ນແຕ່ :other ຢູ່ໃນ :values.',
    'required_with' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເມື່ອ :values ມີຢູ່.',
    'required_with_all' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເມື່ອ :values ມີຢູ່.',
    'required_without' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເມື່ອ :values ບໍ່ມີຢູ່.',
    'required_without_all' => 'ຟີວ :attribute ແມ່ນຈຳເປັນເມື່ອບໍ່ມີ :values ໃດໆ.',
    'same' => 'ຟີວ :attribute ແລະ :other ຕ້ອງກົງກັນ.',
    'size' => [
        'array' => 'ຟີວ :attribute ຕ້ອງມີ :size ລາຍການ.',
        'file' => 'ຟີວ :attribute ຕ້ອງເປັນ :size ກິໂລໄບຕ໌.',
        'numeric' => 'ຟີວ :attribute ຕ້ອງເປັນ :size.',
        'string' => 'ຟີວ :attribute ຕ້ອງເປັນ :size ຕົວອັກສອນ.',
    ],
    'starts_with' => 'ຟີວ :attribute ຕ້ອງເລີ່ມຕົ້ນດ້ວຍຫນຶ່ງໃນ: :values.',
    'string' => 'ຟີວ :attribute ຕ້ອງເປັນສະຕິງ.',
    'timezone' => 'ຟີວ :attribute ຕ້ອງເປັນເຂດເວລາທີ່ຖືກຕ້ອງ.',
    'unique' => ':attribute ນີ້ຖືກໃຊ້ໄປແລ້ວ.',
    'uploaded' => ':attribute ຢອດຂື້ນບໍ່ສຳເລັດ.',
    'uppercase' => 'ຟີວ :attribute ຕ້ອງເປັນຕົວພິມໃຫຍ່.',
    'url' => 'ຟີວ :attribute ຕ້ອງເປັນ URL ທີ່ຖືກຕ້ອງ.',
    'ulid' => 'ຟີວ :attribute ຕ້ອງເປັນ ULID ທີ່ຖືກຕ້ອງ.',
    'uuid' => 'ຟີວ :attribute ຕ້ອງເປັນ UUID ທີ່ຖືກຕ້ອງ.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'ຂໍ້ຄວາມແບບກຳນົດເອງ',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];