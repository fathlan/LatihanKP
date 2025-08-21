CREATE TABLE IF NOT EXISTS public.data_form
(
    id_form_data int8 NOT NULL,
    id_form int8,
    id_registrasi int8,
    data json,
    is_delete boolean,
    create_by int8,
    create_time_at timestamp,
    update_by int8,
    update_time_at timestamp,
    CONSTRAINT data_form_pkey PRIMARY KEY (id_form_data)
);
CREATE TABLE IF NOT EXISTS public.registrasi
(
    id_registrasi int8 NOT NULL,
    no_registrasi int8,
    no_rekam_medis int8,
    nama_pasien varchar(255),
    tanggal_lahir date,
    nik int8,
    create_by int8,
    create_time_at timestamp,
    update_by int8,
    update_time_at timestamp,
    CONSTRAINT registrasi_pkey PRIMARY KEY (id_registrasi)
);