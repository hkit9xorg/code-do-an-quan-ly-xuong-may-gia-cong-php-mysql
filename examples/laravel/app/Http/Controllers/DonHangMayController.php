<?php
// Code mẫu minh họa cấu trúc đồ án để tham khảo cách tổ chức thư mục, không phải source đầy đủ của sản phẩm. Bản đầy đủ kèm báo cáo Word, slide và hướng dẫn cài đặt xem tại https://hotrolaptrinh.github.io/

namespace App\Http\Controllers;

use App\Models\DonHangMay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonHangMayController extends Controller
{
    public function index(Request $request): View
    {
        $danhSach = DonHangMay::query()
            ->timKiem($request->string('q')->toString())
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('don-hang-may.index', compact('danhSach'));
    }

    public function store(Request $request): RedirectResponse
    {
        $duLieu = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string'],
            'gia' => ['required', 'numeric', 'min:0'],
            'so_luong' => ['required', 'integer', 'min:0'],
        ]);

        DonHangMay::create($duLieu + ['trang_thai' => true]);

        return redirect()
            ->route('don-hang-may.index')
            ->with('thong_bao', 'Đã thêm đơn hàng may thành công.');
    }

    public function update(Request $request, DonHangMay $donHangMay): RedirectResponse
    {
        $duLieu = $request->validate([
            'ten' => ['required', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string'],
            'gia' => ['required', 'numeric', 'min:0'],
            'so_luong' => ['required', 'integer', 'min:0'],
            'trang_thai' => ['boolean'],
        ]);

        $donHangMay->update($duLieu);

        return back()->with('thong_bao', 'Đã cập nhật đơn hàng may.');
    }

    public function destroy(DonHangMay $donHangMay): RedirectResponse
    {
        $donHangMay->delete();

        return back()->with('thong_bao', 'Đã xóa đơn hàng may.');
    }
}
