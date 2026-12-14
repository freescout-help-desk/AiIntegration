<div class="conv-top-block clearfix">
    <a href="{{ route('aiintegration.ajax_html', ['action' => 'draft_reply_form', 'param' => $conversation_id]) }}?t={{ time() }}" class="btn btn-sm btn-success" data-trigger="modal" data-modal-title="✦ {{ __('Draft Reply (AI)') }}" data-modal-no-footer="true" data-modal-on-show="aiiDraftReplyModal" data-modal-loader="{{ \Module::getPublicPath(AII_MODULE).'/img/loader.svg' }}" data-modal-class="aii-modal-reply"><span class="text-larger">✦</span> {{ __('Draft Reply (AI)') }}</a>
    <button class="btn btn-default btn-sm  @if ($summary && !$summary_outdated) hidden @endif" type="button" id="aii_summarize" data-loading-text="… {{ __('Summarize') }}">≡ {{ __('Summarize') }}</button>

    <div class="aii-result fs-card-muted @if (!$summary || $summary_outdated) hidden @endif margin-top-10" id="aii_summary">
        @if ($summary && !$summary_outdated)
            @include('aiintegration::partials/summary')
        @endif
    </div>
</div>
