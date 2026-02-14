  <!-- FOOTER LOGOS -->
    @php
$img1 = toBase64('assets/img/print/img.jpg');
$img2 = toBase64('assets/img/print/img2.jpg');
$img3 = toBase64('assets/img/print/img3.jpg');
$img4 = toBase64('assets/img/print/img4.jpg');
@endphp

<div style="display: flex; justify-content: space-between; border-top:1px solid #ccc; align-items: center; width: 100%;">
    <br><img src="{{ $img1 }}" style="height:72px; flex: 1; object-fit: contain; margin-right: 5px;">
    <img src="{{ $img2 }}" style="height:72px; flex: 1; object-fit: contain; margin-right: 5px;">
    <img src="{{ $img3 }}" style="height:72px; flex: 1; object-fit: contain; margin-right: 5px;">
    <img src="{{ $img4 }}" style="height:72px; flex: 1; object-fit: contain;">
</div>


