<?php

use MapasCulturais\API;
use MapasCulturais\ApiQuery;
use MapasCulturais\App;

$app = App::i();

$cards = $app->config['Metabase']['config']['cards']['entities'] ?? [];

$app->applyHook('component(home-metabase).data', [&$cards]);

foreach ($cards as &$card) {
    foreach ($card['data'] as &$data) {
        $query = $data['query'];
        // O cartão dos 7 dias conta só os cadastros do período.
        if (($data['id'] ?? '') === 'agentes-cadastrados-7-dias') {
            $query['createTimestamp'] = API::GTE(date('Y-m-d H:i', strtotime('-7 days')));
        }
        $entity = $data['entity'];
        $api_query = new ApiQuery($entity, $query);
        $data['value'] = $api_query->getCountResult();
    }
}
unset($card, $data);

$this->jsObject['config']['homeMetabase'] = $cards;

return;

