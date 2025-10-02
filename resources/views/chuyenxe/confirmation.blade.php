@if(isset($dat_ve))
    <h1>Đặt vé thành công!</h1>
    <p>Mã đặt vé: {{ $dat_ve->id }}</p>
    <p>Tên khách hàng: {{ $dat_ve->ten_khach_hang }}</p>
    <p>Số lượng vé: {{ $dat_ve->so_luong_ve }}</p>
    <p>Tổng tiền: {{ number_format($dat_ve->tong_tien) }} VNĐ</p>
    <p>Vui lòng đến quầy để thanh toán và nhận vé.</p>
@else
    <p>Không tìm thấy thông tin đặt vé.</p>
@endif
<a href="{{ route('chuyenxe.search_form') }}">Đặt vé chuyến khác</a>
