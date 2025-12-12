@csrf

@if ($errors->any())
    <div class="p-4 mb-5 bg-red-200 text-red-800 rounded-lg shadow">
        <ul class="list-disc pl-6">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="grid grid-cols-2 gap-6">

    {{-- LEFT SIDE --}}
    <div class="space-y-4">

        {{-- TITLE --}}
        <div>
            <label class="font-semibold">Tên sự kiện</label>
            <input type="text" name="title"
                value="{{ old('title', $event->title ?? '') }}"
                class="w-full p-3 border rounded-lg">
        </div>

        {{-- DESCRIPTION --}}
        <div>
            <label class="font-semibold">Mô tả sự kiện</label>
            <textarea name="description" rows="5"
                class="w-full p-3 border rounded-lg">{{ old('description', $event->description ?? '') }}</textarea>
        </div>

        {{-- LOCATION --}}
        <div>
            <label class="font-semibold">Địa điểm</label>
            <input type="text" name="location"
                value="{{ old('location', $event->location ?? '') }}"
                class="w-full p-3 border rounded-lg">
        </div>

        {{-- STATUS --}}
        <div>
            <label class="font-semibold">Trạng thái</label>
            <select name="status" class="w-full p-3 border rounded-lg">
                <option value="draft" {{ (isset($event) && $event->status==='draft')?'selected':'' }}>Nháp</option>
                <option value="published" {{ (isset($event) && $event->status==='published')?'selected':'' }}>Công khai</option>
            </select>
        </div>
         {{-- BANNER --}}
        <div>
            <label class="font-semibold">Banner sự kiện</label>
            <input type="file" name="banner" class="w-full p-2 border rounded">

            @if(isset($event) && $event->banner)
                <img src="/storage/{{ $event->banner }}" class="w-56 rounded-lg mt-3 shadow">
            @endif
        </div>

    </div>


    {{-- RIGHT SIDE --}}
    <div class="space-y-4">

        {{-- TIME --}}
        <div>
            <label class="font-semibold">Thời gian bắt đầu</label>
            <input type="datetime-local" name="start_time"
                value="{{ old('start_time', isset($event->start_time) ? $event->start_time->format('Y-m-d\TH:i') : '') }}"
                class="w-full p-3 border rounded-lg">
        </div>

        <div>
            <label class="font-semibold">Thời gian kết thúc</label>
            <input type="datetime-local" name="end_time"
                value="{{ old('end_time', isset($event->end_time) ? $event->end_time->format('Y-m-d\TH:i') : '') }}"
                class="w-full p-3 border rounded-lg">
        </div>

        {{-- CAPACITY --}}
        <div>
            <label class="font-semibold">Số lượng vé</label>
            <input type="number" name="capacity"
                value="{{ old('capacity', $event->capacity ?? '') }}"
                class="w-full p-3 border rounded-lg">
        </div>

           {{-- TICKET TYPES --}}
    <div class="mt-8 p-4 border rounded-lg bg-gray-50">
        <h3 class="font-semibold text-lg mb-3">Loại vé</h3>

        <div id="ticket-type-wrapper">

            @if(isset($event) && $event->ticketTypes)
                @foreach($event->ticketTypes as $i => $tt)
                    <div class="ticket-item border p-3 mb-3 rounded">
                        <input type="hidden" name="tickettypes[{{ $i }}][id]" value="{{ $tt->id }}">

                        <label>Tên vé</label>
                        <input type="text" name="tickettypes[{{ $i }}][name]"
                            value="{{ $tt->name }}"
                            class="w-full p-2 border rounded mb-2">

                        <label>Giá vé</label>
                        <input type="number" name="tickettypes[{{ $i }}][price]"
                            value="{{ $tt->price }}"
                            class="w-full p-2 border rounded mb-2">

                        <label>Số lượng</label>
                        <input type="number" name="tickettypes[{{ $i }}][stock]"
                            value="{{ $tt->stock }}"
                            class="w-full p-2 border rounded mb-2">

                        <button type="button" onclick="removeTicketType(this)"
                            class="text-red-600 text-sm">Xóa</button>
                    </div>
                @endforeach
            @endif
        </div>

        <button type="button" onclick="addTicketType()"
            class="mt-3 px-3 py-2 bg-green-600 text-white rounded">
            + Thêm loại vé
        </button>
    </div>
    </div>
    

    <script>
    let index = {{ isset($event) ? $event->ticketTypes->count() : 0 }};

    function addTicketType() {
        const html = `
            <div class="ticket-item border p-3 mb-3 rounded">
                <label>Tên vé</label>
                <input type="text" name="tickettypes[${index}][name]" class="w-full p-2 border rounded mb-2">

                <label>Giá vé</label>
                <input type="number" name="tickettypes[${index}][price]" class="w-full p-2 border rounded mb-2">

                <label>Số lượng</label>
                <input type="number" name="tickettypes[${index}][stock]" class="w-full p-2 border rounded mb-2">

                <button type="button" onclick="removeTicketType(this)" class="text-red-600 text-sm">Xóa</button>
            </div>
        `;
        document.getElementById('ticket-type-wrapper').insertAdjacentHTML('beforeend', html);
        index++;
    }

    function removeTicketType(btn) {
        btn.parentElement.remove();
    }
    </script>


</div>


{{-- CHỈ hiện phần "Áp template" khi event đã được lưu (có id) --}}
@if(isset($event) && $event->id)
    <div class="bg-white p-4 rounded shadow mt-6">
        <h3 class="font-bold mb-2">Áp Template Sơ đồ Ghế cho Sự kiện</h3>

        {{-- Form này KHÔNG sử dụng route() để generate action ban đầu vì template id thay đổi
             Action sẽ được set bằng JavaScript khi admin chọn template --}}
        <form id="applyTemplateForm" method="POST" action="#" novalidate>
            @csrf

            <div class="mb-3">
                <label class="block mb-1">Chọn template</label>
                <select id="templateSelect" class="border p-2 w-1/3" required>
                    <option value="">-- Chọn template --</option>
                    @foreach($templates as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Container để render input giá (prices[AREA]) --}}
            <div id="areaPriceContainer" class="mb-3"></div>

            <div>
                <button id="applyTemplateBtn" type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded"
                        disabled>
                    Áp template cho sự kiện
                </button>
            </div>
        </form>
    </div>

    <script>
    (function(){
        const templateSelect = document.getElementById('templateSelect');
        const areaBox = document.getElementById('areaPriceContainer');
        const applyForm = document.getElementById('applyTemplateForm');
        const applyBtn = document.getElementById('applyTemplateBtn');
        // eventId dùng để set action url
        const eventId = "{{ $event->id }}";

        // helper: clear area inputs
        function clearAreaInputs(){ areaBox.innerHTML = ''; applyBtn.disabled = true; applyForm.action = '#'; }

        // khi đổi template
        templateSelect.addEventListener('change', async function(){
            const templateId = this.value;
            clearAreaInputs();
            if(!templateId) return;

            // set form action dynamic (no route() here)
            applyForm.action = `/admin/templates/${templateId}/apply/${eventId}`;

            // fetch khu vực từ endpoint
            try {
                const res = await fetch(`/admin/templates/${templateId}/areas`);
                if(!res.ok) throw new Error('Không load được khu vực template');
                const areas = await res.json(); // expects array of strings
                if(!Array.isArray(areas) || areas.length === 0){
                    areaBox.innerHTML = '<div class="text-sm text-gray-500">Template không có khu vực. Vui lòng kiểm tra template.</div>';
                    applyBtn.disabled = true;
                    return;
                }

                // build inputs for prices
                let html = '<h4 class="font-semibold mb-2">Nhập giá cho từng khu vực (VNĐ)</h4>';
                areas.forEach(area => {
                    // sanitize area name for input name index: use raw area as key in prices[...]
                    html += `<div class="mb-2">
                                <label class="block mb-1">${area}</label>
                                <input required type="number" min="0" name="prices[${area}]" class="border p-2 w-1/3" placeholder="100000">
                            </div>`;
                });

                areaBox.innerHTML = html;
                applyBtn.disabled = false;
            } catch(err) {
                console.error(err);
                areaBox.innerHTML = '<div class="text-sm text-red-500">Lỗi khi tải danh sách khu vực.</div>';
                applyBtn.disabled = true;
            }
        });

        // Prevent submit if no template selected
        applyForm.addEventListener('submit', function(e){
            if(!templateSelect.value){
                e.preventDefault();
                alert('Vui lòng chọn template trước khi áp dụng');
                return false;
            }
            // action must be set by JS; if not, block
            if(!applyForm.action || applyForm.action === '#'){
                e.preventDefault();
                alert('Đang có lỗi, action chưa được set. Xin thử lại.');
                return false;
            }
            // else allow POST to /admin/templates/{template}/apply/{event}
        });

    })();
    </script>
@endif




<button class="mt-6 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-lg">
    {{ isset($event) ? 'Cập nhật Sự kiện' : 'Tạo Sự kiện' }}
</button>
