@extends('layouts.app')

@section('title', 'Upload Center | CC Team Performance')

@section('content')

<div class="upload-page">

<div class="page-header">
    <div>
        <h1>Upload Center</h1>

        <p>
            Upload the monthly CC Team Performance Excel workbook.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif


{{-- ================================================================
     UPLOAD FORM
================================================================ --}}

<div class="card">

    <div class="card-header">
        <div>
            <h2>Upload Performance Excel</h2>

            <p>
                Select the reporting month and upload the official
                CC Team Performance workbook.
            </p>
        </div>
    </div>


    <form
        action="{{ route('uploads.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf


        <div class="form-grid">

            {{-- Reporting Month --}}
            <div class="form-group">

                <label for="reporting_date">
                    Reporting Month
                </label>

                <input
                    type="month"
                    id="reporting_date"
                    name="reporting_date"
                    value="{{ old('reporting_date') }}"
                    required
                >

                @error('reporting_date')
                    <small class="form-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>


            {{-- Upload Type --}}
            <div class="form-group">

                <label for="upload_frequency">
                    Upload Type
                </label>

                <select
                    id="upload_frequency"
                    name="upload_frequency"
                    required
                >
                    <option value="monthly">
                        Monthly
                    </option>
                </select>

                @error('upload_frequency')
                    <small class="form-error">
                        {{ $message }}
                    </small>
                @enderror

            </div>

        </div>


        {{-- Excel File --}}

        <div class="form-group upload-file-group">

            <label for="excel_file">
                Performance Excel File
            </label>

            <input
                type="file"
                id="excel_file"
                name="excel_file"
                accept=".xlsx,.xls"
                required
            >

            <small id="file-name" class="form-help">
                No file selected
            </small>

            @error('excel_file')
                <small class="form-error">
                    {{ $message }}
                </small>
            @enderror

        </div>


        {{-- Upload Information --}}

        <div class="upload-guidelines">

            <strong>Workbook requirements</strong>

            <p>
                The workbook must contain the six CC Team sheets:
                Engineering, Management, Law, Media, Design and Inbound.
            </p>

            <p>
                The reporting month must match the month selected above.
            </p>

            <p>
                Uploading the same month again is blocked while an existing
                upload for that month remains in history.
            </p>

        </div>


        <div class="form-actions">

            <button
                type="submit"
                class="btn btn-primary"
            >
                Analyse &amp; Import
            </button>

        </div>

    </form>

</div>


{{-- ================================================================
     UPLOAD HISTORY
================================================================ --}}

<div class="card">

    <div class="card-header">

        <div>
            <h2>Upload History</h2>

            <p>
                Previously uploaded monthly performance workbooks.
            </p>
        </div>

        <div class="card-meta">
            {{ $uploads->count() }} upload(s)
        </div>

    </div>


    @if($uploads->count() > 0)

        <div class="table-wrap">

            <table class="data-table">

                <thead>

                    <tr>
                        <th>File</th>
                        <th>Reporting Month</th>
                        <th>Type</th>
                        <th>Records</th>
                        <th>Status</th>
                        <th>Uploaded</th>
                        <th></th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($uploads as $upload)

                        <tr>

                            {{-- File --}}
                            <td>

                                <div class="table-primary">
                                    {{ $upload->file_name }}
                                </div>

                            </td>


                            {{-- Reporting Month --}}
                            <td>
                                {{ $upload->reporting_date?->format('F Y') ?? '—' }}
                            </td>


                            {{-- Upload Type --}}
                            <td>
                                {{ ucfirst($upload->upload_frequency ?? 'monthly') }}
                            </td>


                            {{-- Records --}}
                            <td>
                                {{ number_format($upload->records_count ?? 0) }}
                            </td>


                            {{-- Status --}}
                            <td>

                                @if($upload->status === 'completed')

                                    <span class="status-badge status-success">
                                        Completed
                                    </span>

                                @elseif($upload->status === 'processing')

                                    <span class="status-badge status-warning">
                                        Processing
                                    </span>

                                @else

                                    <span class="status-badge status-danger">
                                        Failed
                                    </span>

                                @endif

                            </td>


                            {{-- Uploaded At --}}
                            <td>
                                {{ $upload->uploaded_at?->format('d M Y, h:i A') ?? '—' }}
                            </td>


                            {{-- Delete --}}
                            <td class="table-actions">

                                <form
                                    action="{{ route('uploads.destroy', $upload) }}"
                                    method="POST"
                                    onsubmit="return confirmDelete(
                                        '{{ addslashes($upload->file_name) }}',
                                        {{ $upload->records_count ?? 0 }}
                                    );"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty-state">

            <h3>No Excel uploads yet</h3>

            <p>
                Upload your first monthly performance workbook above.
            </p>

        </div>

    @endif

</div>
</div>

@endsection


@push('scripts')

<script>

    /*
    |--------------------------------------------------------------------------
    | Show Selected File Name
    |--------------------------------------------------------------------------
    */

    const fileInput = document.getElementById('excel_file');
    const fileName = document.getElementById('file-name');

    if (fileInput && fileName) {

        fileInput.addEventListener('change', function () {

            if (this.files && this.files.length > 0) {

                fileName.textContent =
                    this.files[0].name;

            } else {

                fileName.textContent =
                    'No file selected';

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Delete Confirmation
    |--------------------------------------------------------------------------
    */

    function confirmDelete(file, records) {

        return confirm(
            'Delete this upload?\n\n' +

            'File: ' + file + '\n' +

            'Records: ' + records + '\n\n' +

            'This will permanently delete the uploaded Excel file ' +
            'and all performance records associated with this upload.\n\n' +

            'Counsellor master data will NOT be deleted.\n\n' +

            'Do you want to continue?'
        );

    }

</script>

@endpush