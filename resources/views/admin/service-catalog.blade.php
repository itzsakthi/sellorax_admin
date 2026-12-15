@extends('layouts.admin')

@section('title', 'Service Catalog - Sellorax Admin')
@section('page_title', 'Operations / Service Catalog')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-5 rounded-2xl border border-apple-border shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="font-headline text-lg sm:text-xl font-extrabold text-apple-text tracking-tight">Service Appliances & Issues Catalog</h2>
                <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold uppercase tracking-wider">{{ $appliances->total() }} Appliances</span>
            </div>
            <p class="text-xs text-apple-subtle mt-0.5">Manage service appliances, diagnostic issues, and pricing displayed on the Sellorax Service Request page.</p>
        </div>
        <button type="button" onclick="openAddApplianceModal()" class="px-4 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-headline font-bold text-xs transition-all apple-btn shadow-xs flex items-center gap-1.5 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Add Service Appliance</span>
        </button>
    </div>

    <!-- Search & Per-Page Controls -->
    @include('admin.partials.list-controls', [
        'action' => route('admin.service-catalog'),
        'placeholder' => 'Search appliance name or diagnostic issue...',
        'search' => $search,
        'perPage' => $perPage,
        'perPageOptions' => $perPageOptions,
    ])

    <!-- Appliances & Issues Cards -->
    @if($appliances->count() > 0)
    <div class="space-y-5">
        @foreach($appliances as $app)
        <div class="bg-white rounded-2xl border border-apple-border shadow-xs overflow-hidden hover:shadow-md transition-all">
            <div class="p-4 sm:p-5 bg-slate-50/80 border-b border-apple-border flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-lg shadow-2xs">{{ $app->icon ?: '🔧' }}</span>
                    <div>
                        <h3 class="font-headline font-bold text-sm sm:text-base text-apple-text">{{ $app->name }}</h3>
                        <p class="text-[11px] text-apple-subtle">{{ count($app->issues) }} diagnostic issues configured</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="openAddIssueModal({{ $app->id }}, '{{ addslashes($app->name) }}')" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 text-xs font-headline font-bold transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">add</span>
                        <span>Add Issue</span>
                    </button>
                    <button type="button" onclick="openEditApplianceModal({{ json_encode($app) }})" class="px-3 py-1.5 rounded-xl bg-white hover:bg-blue-50 text-slate-700 hover:text-apple-blue border border-slate-200 text-xs font-headline font-bold transition-colors">
                        Edit
                    </button>
                    <form action="{{ route('admin.service-catalog.appliances.destroy', $app->id) }}" method="POST" data-confirm="Delete '{{ $app->name }}' and all its issues?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 text-xs font-headline font-bold transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            @if(count($app->issues) > 0)
            <div class="divide-y divide-slate-100">
                @foreach($app->issues as $iss)
                <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50/80 transition-colors text-xs">
                    <div class="font-semibold text-slate-800">{{ $iss->issue_name }}</div>
                    <div class="flex items-center gap-3 self-end sm:self-auto">
                        <span class="font-headline font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full whitespace-nowrap">
                            ₹{{ number_format($iss->price, 0) }}
                        </span>
                        <button type="button" onclick="openEditIssueModal({{ json_encode($iss) }})" class="p-1 text-slate-400 hover:text-apple-blue transition-colors" title="Edit Issue / Price">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                        </button>
                        <form action="{{ route('admin.service-catalog.issues.destroy', $iss->id) }}" method="POST" data-confirm="Delete issue '{{ $iss->issue_name }}'?" onsubmit="return openDeleteConfirm(this, this.dataset.confirm);" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition-colors" title="Delete Issue">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="p-6 text-center text-xs text-slate-400">No issues added yet. Click "Add Issue" above to add diagnostic issues and pricing.</div>
            @endif
        </div>
        @endforeach
    </div>
    @include('admin.partials.pagination', ['paginator' => $appliances, 'label' => 'appliances'])
    @else
    <div class="bg-white rounded-2xl border border-apple-border p-12 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 rounded-2xl bg-blue-50 text-apple-blue flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[28px]">handyman</span>
        </div>
        <div class="space-y-1">
            <h3 class="font-headline font-bold text-base text-apple-text">{{ $search !== '' ? 'No Matching Service Appliances Found' : 'No Service Appliances Configured Yet' }}</h3>
            <p class="text-xs text-apple-subtle max-w-sm mx-auto">
                {{ $search !== '' ? 'Try a different search keyword or reset filters.' : 'Add service appliances and diagnostic issues to display them on the Service Request page.' }}
            </p>
        </div>
    </div>
    @endif

</div>

<!-- Add / Edit Appliance Modal -->
<div id="applianceCatalogModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-apple-border space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-apple-border">
            <h3 id="applianceModalTitle" class="font-headline font-bold text-base text-apple-text">Add Service Appliance</h3>
            <button type="button" onclick="closeApplianceModal()" class="p-1 text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <form id="applianceCatalogForm" method="POST" class="space-y-4 text-xs font-headline">
            @csrf
            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Appliance Name *</label>
                <input type="text" id="catAppName" name="name" required placeholder="e.g. Dishwasher, Geyser" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-apple-blue/20" />
            </div>
            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Emoji / Icon</label>
                <input type="text" id="catAppIcon" name="icon" placeholder="e.g. ❄️, 🧺, 🔧" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
            </div>
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-apple-border">
                <button type="button" onclick="closeApplianceModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-bold">Save Appliance</button>
            </div>
        </form>
    </div>
</div>

<!-- Add / Edit Issue Modal -->
<div id="issueCatalogModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-apple-border space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-apple-border">
            <h3 id="issueModalTitle" class="font-headline font-bold text-base text-apple-text">Add Diagnostic Issue</h3>
            <button type="button" onclick="closeIssueModal()" class="p-1 text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>
        <form id="issueCatalogForm" method="POST" class="space-y-4 text-xs font-headline">
            @csrf
            <input type="hidden" id="catIssueAppId" name="service_appliance_id" />
            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Issue Description *</label>
                <input type="text" id="catIssueName" name="issue_name" required placeholder="e.g. Compressor Not Starting" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-apple-blue/20" />
            </div>
            <div class="space-y-1">
                <label class="block font-bold text-slate-700">Price (₹) *</label>
                <input type="number" step="1" min="0" id="catIssuePrice" name="price" required placeholder="999" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none" />
            </div>
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-apple-border">
                <button type="button" onclick="closeIssueModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-apple-blue hover:bg-blue-600 text-white font-bold">Save Issue</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddApplianceModal() {
        document.getElementById('applianceModalTitle').textContent = 'Add Service Appliance';
        document.getElementById('applianceCatalogForm').action = "{{ route('admin.service-catalog.appliances.store') }}";
        document.getElementById('catAppName').value = '';
        document.getElementById('catAppIcon').value = '🔧';
        const m = document.getElementById('applianceCatalogModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function openEditApplianceModal(app) {
        document.getElementById('applianceModalTitle').textContent = 'Edit Service Appliance';
        document.getElementById('applianceCatalogForm').action = `/service-catalog/appliances/${app.id}/update`;
        document.getElementById('catAppName').value = app.name || '';
        document.getElementById('catAppIcon').value = app.icon || '';
        const m = document.getElementById('applianceCatalogModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeApplianceModal() {
        const m = document.getElementById('applianceCatalogModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }

    function openAddIssueModal(appId, appName) {
        document.getElementById('issueModalTitle').textContent = `Add Issue for ${appName}`;
        document.getElementById('issueCatalogForm').action = "{{ route('admin.service-catalog.issues.store') }}";
        document.getElementById('catIssueAppId').value = appId;
        document.getElementById('catIssueName').value = '';
        document.getElementById('catIssuePrice').value = '';
        const m = document.getElementById('issueCatalogModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function openEditIssueModal(iss) {
        document.getElementById('issueModalTitle').textContent = 'Edit Diagnostic Issue';
        document.getElementById('issueCatalogForm').action = `/service-catalog/issues/${iss.id}/update`;
        document.getElementById('catIssueAppId').value = iss.service_appliance_id;
        document.getElementById('catIssueName').value = iss.issue_name || '';
        document.getElementById('catIssuePrice').value = iss.price || 199;
        const m = document.getElementById('issueCatalogModal');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeIssueModal() {
        const m = document.getElementById('issueCatalogModal');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection
