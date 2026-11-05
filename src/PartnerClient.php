<?php

declare(strict_types=1);

namespace Gurmehub\Odemehub;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;

/**
 * ödemehub as a partner talks to it: with the partner's own credentials,
 * over the teams the partner opens. Every request leaves signed with the
 * partner's secret and every answer is checked against it, the same way
 * a team's gateway does it.
 *
 * A team opened here comes back with its own credentials; everything
 * done inside it — payment accounts, webhook addresses, the checkout
 * design, payments — goes through that team's own `Client`, which
 * `teamClient()` builds.
 *
 * There is one method per endpoint, named after it: `create-team` is
 * `createTeam()`, and takes a `Request\CreateTeam`.
 */
final class PartnerClient
{
    private readonly ClientInterface $http;

    private readonly Transport $transport;

    public function __construct(
        private readonly PartnerOptions $options,
        ?ClientInterface $http = null,
    ) {
        $this->http = $http ?? new GuzzleClient(['timeout' => 60]);
        $this->transport = new Transport($this->http, new Signature($options->apiSecret), $options->apiKey);
    }

    /**
     * Open a team the partner owns, with the modules asked for, free. Keep
     * the credentials that come back: the team is reached with them.
     */
    public function createTeam(Request\CreateTeam $team = new Request\CreateTeam): Response\PartnerTeamDetails
    {
        return Response\PartnerTeamDetails::fromArray($this->send($team));
    }

    /**
     * The teams the partner opened — by slug, or every one of them — a
     * page at a time, oldest first, each with its credentials.
     */
    public function retrieveTeams(Request\RetrieveTeams $teams = new Request\RetrieveTeams): Response\PartnerTeamList
    {
        return Response\PartnerTeamList::fromArray($this->send($teams));
    }

    /**
     * Leave a team with just the modules sent on, free. The ones only
     * ödemehub switches stay as they are.
     */
    public function updateTeamModules(Request\UpdateTeamModules $team): Response\PartnerTeamDetails
    {
        return Response\PartnerTeamDetails::fromArray($this->send($team));
    }

    /**
     * Delete a team for good, with everything in it. Its credentials stop
     * working at once.
     */
    public function deleteTeam(Request\DeleteTeam $team): Response\DeletedTeam
    {
        return Response\DeletedTeam::fromArray($this->send($team));
    }

    /**
     * The client of a team the partner opened: its own gateway, at the
     * partner's address, with the team's own credentials.
     */
    public function teamClient(Response\PartnerTeam $team): Client
    {
        return new Client(new Options(
            baseUrl: $this->options->baseUrl,
            team: $team->slug,
            apiKey: $team->apiKey,
            apiSecret: $team->apiSecret,
        ), $this->http);
    }

    /**
     * Sign what is being asked for, hand it to the partner endpoint and
     * read the answer back.
     *
     * @return array<string, mixed>
     */
    private function send(Request\Message $message): array
    {
        return $this->transport->send($message, $this->options->path($message->path()), $this->options->url($message->path()));
    }
}
