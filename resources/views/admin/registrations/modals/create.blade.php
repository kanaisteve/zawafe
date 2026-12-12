<!-- Modal -->
<div class="modal fade" id="new-registration" tabindex="-1" role="dialog" aria-labelledby="newEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title mb-0" id="newCatgoryLabel">Alliance for Water Stewardship Foundation Workshop</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.events.store') }}" class="needs-validation" novalidate enctype="multipart/form-data">
                    @csrf

                    <!-- How did you hear about us? -->
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="parent">
                                How did you hear about us?
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select shadow-none" name="hear_about_us" required>
                                <option selected value="">--Select Category--</option>
                                <option value="invited">I was invited</option>
                                <option value="social media">Social Media</option>
                                <option value="refered">I was refered</option>
                                <option value="other">Other</option>
                            </select>
                            @error('hear_about_us')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Description -->
                        <div class="col">
                            <p class="fw-bold mb-0">Who should attend?</p>
                            <p class="text-secondary mb-0">
                                The workshop is aimed at private companies operating in Zambia, the public sector, civil soiety groups, and NGOs interested in water and environmental stewardship in Zambia and promoting the Alliance for Water Stewardship Standards in Zambia.
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <p class="fw-bold mb-0">Workshop Date</p>
                            <p class="text-secondary mb-0">
                                25th to 26th February 2025
                            </p>
                        </div>

                        <div class="col">
                            <p class="fw-bold mb-0">Field Trip</p>
                            <p class="text-secondary mb-0">
                               27th to 28th February 2025
                            </p>
                        </div>
                    </div>

                    <div class="row mb-3">

                        <div class="col">
                            <p class="fw-bold mb-0">Venue</p>
                            <p class="text-secondary mb-0">
                               TBA
                            </p>
                        </div>

                        <div class="col">
                            <p class="fw-bold mb-0">Deadline</p>
                            <p class="text-secondary mb-0">
                                21st February, 2025
                            </p>
                        </div>
                    </div>

                    <!-- How did you hear about us? -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label" for="parent">
                                Will you take part in the field visits as part of the workshop?
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select shadow-none" name="hear_about_us" required>
                                <option selected value="">--Select--</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                                <option value="maybe">Maybe</option>
                                <option value="proxy">Proxy</option>
                            </select>
                            @error('hear_about_us')
                                <span class="text-danger"> {{ $message }} </span>
                            @enderror
                        </div>
                        <small class="text-secondary mb-3">
                            All participants are expected to be part of the field trip to British American Tobacco and Zambia Breweries.
                        </small>
                    </div>

                    <!-- Contact Info -->
                    <div class="row mb-3">
                        <div class="col">
                            {{-- <p class="fw-bold mb-0">Who should attend?</p> --}}
                           <p>
                                <em class="text-secondary font-italic mb-3">
                                    For any inquiries, please contact Sandra Ngozo, Sonile Mutafya or Wyness Zimba on luwsisecretariat@gmail.com, sonilemutafya@giz.de, and wynesszimba@giz.de
                                </em>
                           </p>
                            <em class="text-secondary mb-3">
                                Please note that due to the nature of the event and its content, it will be held in-person only, and there will be no virtual option available.
                            </em>
                        </div>
                    </div>

                    <div class="mt-2 text-end">
                        <button type="submit" class="btn btn-primary">Register</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>