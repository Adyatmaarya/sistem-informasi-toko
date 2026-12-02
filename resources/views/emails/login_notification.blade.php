<x-mail::message>
# Pemberitahuan Login SITOKO

Halo {{ $user->name }},

Kami mendeteksi bahwa akun Anda berhasil melakukan login ke aplikasi SITOKO.

**Informasi Akun:**

- Nama: {{ $user->name }}
- Email: {{ $user->email }}
- Waktu Login: {{ now()->format('d-m-Y H:i:s') }}

Jika aktivitas ini bukan dilakukan oleh Anda, segera hubungi administrator.

Terima kasih,

{{ config('app.name') }}
</x-mail::message>
