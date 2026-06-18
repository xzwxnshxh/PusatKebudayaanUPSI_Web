@extends('client.layout')

@section('content')
<div class="page">
    <section class="section">
        <a class="btn btn-outline" href="{{ route('client.records') }}">← Kembali</a>
        <div style="height:18px;"></div>

        @php
            $status = $helpers->helperDisplayStatus($appointment);
            $statusKey = strtolower(str_replace(' ', '-', $status));
            $statusLower = strtolower($status);
            $clientType = $helpers->helperClientType($appointment);
            $isStaff = in_array(strtolower($clientType), ['staff', 'staf']);
            $isPelajar = strtolower($clientType) === 'pelajar';
            $invoice = $invoice ?? null;
            $invoiceUrl = $helpers->helperInvoiceUrl($appointment, $rentalRecord ?? null, $invoice);
            $showRentalInfo = $helpers->helperShouldShowRentalInfo($appointment, $rentalRecord ?? null);
        @endphp

        <div class="card card-pad">
            <div class="table-title">
                <h2 style="margin:0;color:var(--deep-blue);">Butiran Rekod Sewaan</h2>
                <span class="badge {{ $statusKey }}">{{ $status }}</span>
            </div>

            <div class="info-box" style="margin-bottom:18px;">
                <label>Status Semasa</label>
                <strong>{{ $status }}</strong>
            </div>

            <div class="table-title">
                <h3 style="margin:0;color:var(--deep-blue);">Maklumat Pelanggan</h3>
                <span style="font-weight:900;color:var(--muted);">Customer Information</span>
            </div>

            <div class="grid grid-2">
                <div class="info-box">
                    <label>Nama Pelanggan</label>
                    <strong>{{ $appointment->client_name ?? $appointment->name ?? '-' }}</strong>
                </div>
                <div class="info-box">
                    <label>Nombor Telefon</label>
                    <strong>{{ $appointment->phone ?? $appointment->phone_number ?? '-' }}</strong>
                </div>
                <div class="info-box">
                    <label>Emel</label>
                    <strong>{{ $appointment->email ?? $appointment->client_email ?? '-' }}</strong>
                </div>
                <div class="info-box">
                    <label>Jenis Pelanggan</label>
                    <strong>{{ $clientType }}</strong>
                </div>

                @if($isStaff)
                    <div class="info-box">
                        <label>Nombor Pekerja</label>
                        <strong>{{ $appointment->staff_no ?? $rentalRecord->staff_no ?? '-' }}</strong>
                    </div>
                    <div class="info-box">
                        <label>Pusat Tanggungjawab (PTJ)</label>
                        <strong>{{ $appointment->ptj ?? $rentalRecord->ptj ?? '-' }}</strong>
                    </div>
                @elseif($isPelajar)
                    <div class="info-box">
                        <label>No. Matrik</label>
                        <strong>{{ $appointment->matric_no ?? $rentalRecord->matric_no ?? '-' }}</strong>
                    </div>
                    <div class="info-box">
                        <label>Jurusan</label>
                        <strong>{{ $appointment->programme ?? $appointment->jurusan ?? $rentalRecord->programme ?? '-' }}</strong>
                    </div>
                @else
                    <div class="info-box">
                        <label>No. Matrik / No. Pekerja</label>
                        <strong>-</strong>
                    </div>
                    <div class="info-box">
                        <label>Jurusan / PTJ</label>
                        <strong>-</strong>
                    </div>
                @endif
            </div>
        </div>

        <div class="section card card-pad">
            <div class="table-title">
                <div class="icon-square">📦</div>
                <h3>Maklumat Barang Disewa</h3>
                <span style="font-weight:900;color:var(--muted);">Item Information</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Kuantiti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $item['name'] }}</strong></td>
                                <td>{{ $item['category'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Tiada item direkodkan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="info-box" style="margin-top:18px;">
                <label>Tujuan Sewaan</label>
                <strong>{{ $helpers->helperPurpose($appointment) }}</strong>
            </div>
        </div>

        <div class="section card card-pad">
            <div class="table-title">
                <div class="icon-square">📅</div>
                <h3>Maklumat Temu Janji</h3>
                <span style="font-weight:900;color:var(--muted);">Appointment Information</span>
            </div>

            <div class="info-grid">
                <div class="info-box">
                    <label>Tarikh Temu Janji / Ambil Barang</label>
                    <strong>{{ $helpers->helperPickupDate($appointment) }}</strong>
                </div>
                <div class="info-box">
                    <label>Tarikh Disahkan Admin</label>
                    <strong>{{ $helpers->helperConfirmedDate($appointment) }}</strong>
                </div>
                <div class="info-box">
                    <label>Masa Temu Janji</label>
                    <strong>{{ $helpers->helperAppointmentTime($appointment, $rentalRecord ?? null) }}</strong>
                </div>
                <div class="info-box">
                    <label>Jangkaan Tarikh Pemulangan Barang</label>
                    <strong>{{ $helpers->helperReturnDate($appointment) }}</strong>
                </div>
                <div class="info-box">
                    <label>Tarikh Selesai / Dikemaskini</label>
                    <strong>{{ $helpers->helperClosedDate($appointment) }}</strong>
                </div>
                <div class="info-box">
                    <label>Status Permohonan</label>
                    <strong>{{ $status }}</strong>
                </div>
            </div>
        </div>

        @if($showRentalInfo)
            <div class="section card card-pad">
                <div class="table-title">
                    <div class="icon-square">🧾</div>
                    <h3>Rekod Sewaan dan Resit</h3>
                    <span style="font-weight:900;color:var(--muted);">Rental Record & Receipt</span>
                </div>

                <div class="info-grid">
                    <div class="info-box">
                        <label>Jumlah Harga</label>
                        <strong>{{ $helpers->helperPrice($appointment, $rentalRecord ?? null) }}</strong>
                    </div>
                    <div class="info-box">
                        <label>Status Bayaran</label>
                        <strong>{{ $helpers->helperPaymentStatus($appointment, $rentalRecord ?? null) }}</strong>
                    </div>
                </div>

                <div class="info-box" style="margin-top:18px;">
                    <label>Resit / Invois</label>
                    @if($invoiceUrl)
                        <a class="btn btn-blue" href="{{ $invoiceUrl }}" target="_blank">Lihat Invois</a>
                    @else
                        <strong>-</strong>
                    @endif
                </div>
            </div>
        @endif

        @if($statusLower === 'completed')
            <div class="section card card-pad">
                <div class="table-title">
                    <div class="icon-square">↩️</div>
                    <h3>Maklumat Pemulangan Barang</h3>
                    <span style="font-weight:900;color:var(--muted);">Return Information</span>
                </div>

                <div class="info-grid">
                    <div class="info-box">
                        <label>Tarikh Pemulangan Barang</label>
                        <strong>{{ $helpers->helperActualReturnDate($appointment, $rentalRecord ?? null) }}</strong>
                    </div>
                    <div class="info-box">
                        <label>Kuantiti Yang Dipulang</label>
                        <strong>{{ $helpers->helperReturnedQuantity($appointment, $rentalRecord ?? null, $items) }}</strong>
                    </div>
                    <div class="info-box" style="grid-column:1 / -1;">
                        <label>Catatan Admin</label>
                        <strong>{{ $helpers->helperAdminNote($appointment, $rentalRecord ?? null) }}</strong>
                    </div>
                </div>
            </div>
        @endif
    </section>
</div>
@endsection
