@php
    $kopLogoSrc = \App\Support\PrintLogo::dataUri();
@endphp
<div class="kop-header" style="text-align: center; margin-bottom: 15px; width: 100%;">
    <table style="width: 100%; margin: 0 auto; border-collapse: collapse; border: none;">
        <tr>
            <td style="width: 78px; vertical-align: middle; text-align: center; padding: 0 8px 0 0; border: none;">
                @if($kopLogoSrc)
                    <img src="{{ $kopLogoSrc }}" alt="Logo Kota Cirebon" style="width: 68px; height: auto;">
                @endif
            </td>
            <td style="vertical-align: middle; text-align: center; border: none; padding: 0;">
                <div style="font-family: 'Times New Roman', Times, serif; font-size: 13pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; color: #000; letter-spacing: 0.5px;">PEMERINTAH KOTA CIREBON</div>
                <div style="font-family: 'Times New Roman', Times, serif; font-size: 15pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; color: #000; letter-spacing: 0.5px; margin-top: 2px;">DINAS PERHUBUNGAN</div>
                <div style="font-family: 'Times New Roman', Times, serif; font-size: 12pt; font-weight: bold; text-transform: uppercase; line-height: 1.2; color: #000; margin-top: 2px;">UPT PENERANGAN JALAN UMUM</div>
                <div style="font-family: 'Times New Roman', Times, serif; font-size: 9pt; color: #000; margin-top: 4px; line-height: 1.2;">Jl. Dukuh Semar No.9, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133</div>
            </td>
            <td style="width: 78px; border: none; padding: 0;"></td>
        </tr>
    </table>
    <div style="border-top: 3px solid #000; margin-top: 8px; width: 100%; clear: both;"></div>
    <div style="border-top: 1px solid #000; margin-top: 2px; width: 100%; clear: both;"></div>
</div>
