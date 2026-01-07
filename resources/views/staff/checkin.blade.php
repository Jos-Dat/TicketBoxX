@extends('layouts.staff')

@section('content')
<div class="w-full max-w-md px-4">

  <div class="text-center mb-4">
    <h2 class="text-lg font-semibold">Quét mã QR vé</h2>
    <p class="text-sm text-gray-400">Đưa camera vào mã QR</p>
  </div>

  <div class="relative rounded-xl overflow-hidden border-4 border-green-500 shadow-lg">
    <div id="reader" class="w-full aspect-square bg-black"></div>

    {{-- Khung quét --}}
    <div class="absolute inset-0 pointer-events-none">
      <div class="border-2 border-green-400 absolute inset-6 rounded-lg animate-pulse"></div>
    </div>
  </div>

  <p class="mt-4 text-center text-xs text-gray-500">
    Vé hợp lệ sẽ tự động xác nhận
  </p>
</div>
@endsection

@push('scripts')
{{-- <script src="https://unpkg.com/html5-qrcode"></script>
<script>
  const qr = new Html5Qrcode("reader");

qr.start(
    { facingMode: "environment" },
    {
        fps: 10,
        qrbox: { width: 250, height: 250 }
    },
    qrCodeMessage => {
        window.location.href = qrCodeMessage;
    },
    error => {}
);
</script> --}}
<div id="result" class="mt-4 text-lg font-bold"></div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const result = document.getElementById('result');
    const qr = new Html5Qrcode("reader");

    qr.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        (text) => {
            qr.pause();

            fetch("{{ route('staff.checkin.verify') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ qr: text })
            })
            .then(res => res.json())
            .then(data => {
                console.log(data);

                if (data.status === 'success') {
                    result.innerHTML = "✔ Check-in thành công";
                    result.className = "text-green-600";
                } else {
                    result.innerHTML = "❌ " + data.message;
                    result.className = "text-red-600";
                }

                setTimeout(() => qr.resume(), 1500);
            })
            .catch(err => {
                console.error(err);
                result.innerHTML = "❌ Lỗi hệ thống";
                result.className = "text-red-600";
                qr.resume();
            });
        },
        (err) => {
            // ignore scan errors
        }
    ).catch(err => {
        console.error("CAMERA ERROR", err);
    });
});
</script>

@endpush