<?php

namespace App\Http\Controllers;

use App\DTO\QueryParams;
use App\Traits\ResponseHandlerTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ResponseHandlerTrait, ValidatesRequests;

    protected function buildQueryParams(Request $request): QueryParams
    {
        return new QueryParams(
            paginate: $request->boolean('paginate', true),
            perPage: (int) $request->input('per_page', 15),
            relations: $request->input('relations', []),
            filters: $request->input('filters', []),
            sortBy: $request->input('sort_by'),
            sortOrder: $request->input('sort_order', 'asc'),
        );
    }
}
