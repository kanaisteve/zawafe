<div id="delete-event-{{ $event->id }}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-bottom-0 justify-content-center">
                <h4 class="modal-title" id="topModalLabel">
                    <i class="bi bi-exclamation-triangle text-danger text-center" style="font-size: 5rem;"></i>
                </h4>
            </div>
            <div class="modal-body pt-2">
                <form class="row g-3" method="POST" action="{{ route('admin.events.destroy', $event->id) }}">
                    @csrf
                    @method('DELETE')

                    <div class="text-center mt-0">
                        <h5>Are you sure?</h5>
                        <p> Are you sure you want to permanently delete this event?</p>
                    </div>

                    <div class="modal-footer justify-content-center mt-0">
                    {{-- <div class="modal-footer border-top-0 justify-content-center mt-0"> --}}
                        <button type="button" class="btn btn-danger shadow-none" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success shadow-none">Yes</button>
                    </div>
                </form><!-- End Delete Event Category Form -->
            </div>
        </div>
    </div>
</div><!-- /.modal -->

