<!-- Modal -->
<div class="modal fade" id="show-registration-{{ $participant->id }}" tabindex="-1" role="dialog" aria-labelledby="showEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title mb-0" id="newCatgoryLabel">Participant: {{ $participant->full_name }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="" class="row needs-validation" novalidate enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- 1. First Name & Last Name -->
                    <div class="row mb-3">
                        <div class="col">
                            <p class="fw-bold mb-0">First Name</p>
                            <p class="text-secondary mb-0">
                                {{ $participant->first_name }}
                            </p>
                        </div>

                        <div class="col">
                            <p class="fw-bold mb-0">Last Name</p>
                            <p class="text-secondary mb-0">
                                {{ $participant->last_name }}
                            </p>
                        </div>
                    </div>

                    <!-- 2. Phone & Email -->
                    <div class="row mb-3">
                        <div class="col">
                            <p class="fw-bold mb-0">Phone</p>
                            <p class="text-secondary mb-0">
                                {{ $participant->phone }}
                            </p>
                        </div>

                        <div class="col">
                            <p class="fw-bold mb-0">Email</p>
                            <p class="text-secondary mb-0">
                                {{ $participant->email }}
                            </p>
                        </div>
                    </div>

                    <!-- 3. Gender & Role -->
                    <div class="row mb-3">
                        <div class="col">
                            <p class="fw-bold mb-0">Gender</p>
                            <p class="text-secondary mb-0">
                                {{ ucwords($participant->gender) }}
                            </p>
                        </div>

                        <div class="col">
                            <p class="fw-bold mb-0">Role</p>
                            <p class="text-secondary mb-0">
                                {{ ucwords($participant->role) }}
                            </p>
                        </div>
                    </div>

                    <!-- 4. City & Country -->
                    <div class="row mb-3">
                        <div class="col">
                            <p class="fw-bold mb-0">City</p>
                            <p class="text-secondary mb-0">
                                {{ ucwords($participant->city) }}
                            </p>
                        </div>

                        <div class="col">
                            <p class="fw-bold mb-0">Country</p>
                            <p class="text-secondary mb-0">
                                {{ ucwords($participant->country) }}
                            </p>
                        </div>
                    </div>

                    <!-- 5. Registered At & Payment Status -->
                    <div class="row mb-3">

                        <div class="col">
                            <p class="fw-bold mb-0"> Registered At </p>
                            <p class="text-secondary mb-0">{{ $participant->created_at_formatted }}</p>
                        </div>
                        
                        <div class="col">
                            <p class="fw-bold mb-0">Payment Status</p>
                            <p class="text-secondary mb-0">
                                @if($participant->payment_status == 'pending')
                                    <span class="badge-dot bg-warning me-1 d-inline-block align-middle"></span>
                                    Pending
                                @elseif($participant->payment_status == 'approved')
                                    <span class="badge-dot bg-success me-1 d-inline-block align-middle"></span>
                                    Approved
                                @else 
                                    N/A
                                @endif
                            </p>
                        </div>

                    </div>

                    <div class="mt-2 text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>