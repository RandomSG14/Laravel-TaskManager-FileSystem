@extends('layouts.app')

@section('title', 'My Files')

@section('page-title', 'My Files')

@section('content')
    <div class="container-fluid">
        <!-- Welcome Section -->
        <div class="row mb-6">
            <div class="col-12">
                <div class="welcome-section">
                    <h1 class="welcome-title">Good {{ now()->format('A') === 'AM' ? 'morning' : (now()->format('H') < 18 ? 'afternoon' : 'evening') }}, Hyper Rank Up Magic ! 👋</h1>
                    <p class="welcome-subtitle">Here's what's happening with your tasks today.</p>    
             </div>
            </div>

            <div>
    <nav class="flex items-center justify-between p-1 mb-3">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            
        </ol>

        <div class="flex">
            <label class="flex items-center mr-3">
                Only Favourites
                <input type="checkbox" id="onlyFavouritesCheckbox" class="ml-2 rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </label>
         
        </div>
    </nav>
    
    <div class="flex-grow-1 overflow-auto">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th class="text-start" style="width: 30px; max-width: 30px; padding-right: 0;">
                    <input type="checkbox" id="selectAllCheckbox" class="form-check-input">
                </th>
                <th class="text-start"></th>
                <th class="text-start">Name</th>
                @if(request('search'))
                    <th class="text-start">Path</th>
                @endif
                <th class="text-start">Owner</th>
                <th class="text-start">Last Modified</th>
                <th class="text-start">Size</th>
            </tr>
        </thead>
        <tbody>
            {{-- Table rows will be dynamically inserted here --}}
        </tbody>
    </table>

    @if(empty($files->data))
        <div class="py-5 text-center text-muted">
            There is no data in this folder
        </div>
    @endif
    
    <div id="loadMoreIntersect"></div>
</div>


@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/dashboard/style.css') }}">
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>

</script>

@endpush
