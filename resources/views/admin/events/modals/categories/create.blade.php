<!-- Modal -->
<div class="modal fade" id="new-event-catgory" tabindex="-1" role="dialog" aria-labelledby="newCatgoryLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title mb-0" id="newCatgoryLabel">Create New Category</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('admin.event_categories.store') }}" class="needs-validation" novalidate>
          @csrf

          <div class="mb-3 mb-2">
            <label class="form-label" for="title">
              Name
              <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control shadow-none" placeholder="Enter category name" name="name" required />
            <div class="invalid-feedback">Please enter category.</div>
          </div>
          <div class="text-end">
            <button type="submit" class="btn btn-primary">Add New Category</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>