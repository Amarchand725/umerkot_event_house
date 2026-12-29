<x-app-layout>
    @section('title', ($title ?? 'Business Settings').' - '.config('app.name', 'Laravel'))

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="fw-bold mb-1">Business Settings</h4>
                    <p class="text-muted mb-0">Update the business information used by the website.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            @forelse ($settingsByCategory as $category => $settings)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ \Illuminate\Support\Str::headline($category) }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            @foreach ($settings as $setting)
                                <div class="col-12">
                                    <form method="POST" action="{{ route($routeInitialize.'.update', $setting) }}" class="border rounded p-3">
                                        @csrf
                                        @method('PUT')

                                        <div class="row g-3 align-items-end">
                                            <div class="col-lg-3">
                                                <label class="form-label fw-semibold" for="setting-{{ $setting->id }}">
                                                    {{ \Illuminate\Support\Str::headline($setting->key ?? 'Setting') }}
                                                </label>
                                                <div class="small text-muted">Key: {{ $setting->key }}</div>
                                            </div>

                                            <div class="col-lg-6">
                                                @if ($setting->input_type === 'textarea')
                                                    <textarea id="setting-{{ $setting->id }}" name="value" class="form-control" rows="3">{{ old('value', $setting->value) }}</textarea>
                                                @elseif ($setting->input_type === 'checkbox')
                                                    <input type="hidden" name="value" value="0">
                                                    <div class="form-check form-switch pt-2">
                                                        <input id="setting-{{ $setting->id }}" name="value" value="1" type="checkbox" class="form-check-input" {{ old('value', $setting->value) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="setting-{{ $setting->id }}">Enabled</label>
                                                    </div>
                                                @else
                                                    <input id="setting-{{ $setting->id }}" name="value" type="{{ in_array($setting->input_type, ['text', 'url', 'email', 'time'], true) ? $setting->input_type : 'text' }}" class="form-control" value="{{ old('value', $setting->value) }}">
                                                @endif
                                            </div>

                                            <div class="col-lg-2">
                                                <input type="hidden" name="status" value="0">
                                                <div class="form-check form-switch">
                                                    <input id="public-{{ $setting->id }}" name="status" value="1" type="checkbox" class="form-check-input" {{ old('status', $setting->status) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="public-{{ $setting->id }}">Send to website</label>
                                                </div>
                                            </div>

                                            <div class="col-lg-1 d-grid">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="card"><div class="card-body text-muted">No business settings found. Run the business settings seeder first.</div></div>
            @endforelse
        </div>
    </div>
</x-app-layout>
