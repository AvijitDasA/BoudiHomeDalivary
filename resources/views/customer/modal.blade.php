<!-- Meal Edit Modal -->
<div class="modal fade meal-modal" id="mealModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content meal-border">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">@yield("modals_title")</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>

      <form action="@yield('modals_action')" method="POST">
        @csrf

        <div class="modal-body">

            @yield("modals_body")

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">
            Close
          </button>
          <button type="submit" class="btn btn-primary px-4">
            Save
          </button>
        </div>

      </form>

    </div>
  </div>
</div>
