<?php

namespace Blueink\ClientSDK;

class TemplateSubClient extends SubClient
{
    /**
     * Return a Paginated iterator that lazily fetches Template pages.
     */
    public function pagedList(int $page = 1, int $per_page = 50, ?array $query_params = null): Paginated
    {
        $fn = function (array $args) {
            return $this->list($args['page'], $args['per_page'], $args['additional_data']);
        };

        return new Paginated($fn, $page, $per_page, $query_params);
    }

    public function list(?int $page = null, ?int $per_page = null, ?array $query_params = null): NormalizedResponse
    {
        $url = $this->buildURL(TemplateEndpoints::list());
        $params = $this->buildParams($page, $per_page, $query_params);

        return $this->request->get($url, ['query' => $params]);
    }

    public function retrieve(string $template_id): NormalizedResponse
    {
        return $this->request->get($this->buildURL(TemplateEndpoints::retrieve($template_id)));
    }

    /**
     * Partially update a Template (PATCH). Typically used to update metadata
     * on an existing Template.
     */
    public function update(string $template_id, array $data): NormalizedResponse
    {
        $url = $this->buildURL(TemplateEndpoints::update($template_id));

        return $this->request->patch($url, ['json' => $data]);
    }

    /**
     * Soft-delete a Document Template (DELETE). The API disables the template
     * and removes it from account libraries (HTTP 204). Globally shared
     * templates cannot be deleted (HTTP 403).
     */
    public function delete(string $template_id): NormalizedResponse
    {
        return $this->request->delete($this->buildURL(TemplateEndpoints::delete($template_id)));
    }

    /**
     * Validate a Document Template (GET). Returns every validation message
     * explaining why the template cannot be used, or an empty list when the
     * template is valid.
     */
    public function validate(string $template_id): NormalizedResponse
    {
        return $this->request->get($this->buildURL(TemplateEndpoints::validate($template_id)));
    }

    /**
     * Create an embedded Document Template preparation session.
     *
     * Pass `allowed_data_flow_tags` as exact tag names or namespace-prefix
     * patterns such as `acme:*`. An empty list allows no tags; omit the field
     * to leave the session unfiltered.
     */
    public function createPreparationSession(array $data = []): NormalizedResponse
    {
        $url = $this->buildURL(TemplateEndpoints::createPreparationSession());
        // PHP encodes [] as a JSON list; the API expects a JSON object ({}).
        $payload = $data === [] ? new \stdClass() : $data;

        return $this->request->post($url, ['json' => $payload]);
    }
}
