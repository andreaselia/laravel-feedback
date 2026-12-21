<?php

namespace AndreasElia\Feedback\Http\Controllers;

use AndreasElia\Feedback\Http\Requests\FeedbackRequest;
use AndreasElia\Feedback\Models\Feedback;
use Illuminate\Routing\Controller;

class StoreFeedbackSubmission extends Controller
{
    public function __invoke(FeedbackRequest $request)
    {
        Feedback::create($request->validated());

        return response('Success!', 200);
    }
}
