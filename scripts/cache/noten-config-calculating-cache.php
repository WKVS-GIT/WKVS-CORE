<?php

return [
    'default_values' => array (
  10 => 0.0,
  11 => 0.0,
  20 => 0.0,
  40 => 0.0,
  50 => 0.0,
  60 => 0.0,
  70 => 0.0,
  80 => 0.0,
),
    'pro_geraet' => array (
  10 => 1,
  11 => 1,
  20 => 1,
  40 => 1,
  50 => 1,
  60 => 1,
  70 => 1,
  80 => 0,
),
    'geraete_json' => array (
  10 => 
  array (
  ),
  11 => 
  array (
  ),
  20 => 
  array (
  ),
  40 => 
  array (
  ),
  50 => 
  array (
  ),
  60 => 
  array (
  ),
  70 => 
  array (
  ),
  80 => 
  array (
    0 => 0,
  ),
),
    'anzahl_laeufe_json' => array (
  10 => 
  array (
    'default' => 1,
    1 => 
    array (
      'all' => 2,
    ),
  ),
  11 => 
  array (
    'default' => 1,
    1 => 
    array (
      'all' => 2,
    ),
  ),
  20 => 
  array (
    'default' => 1,
    1 => 
    array (
      'all' => 2,
    ),
  ),
  40 => 
  array (
    'default' => 1,
    1 => 
    array (
      'all' => 2,
    ),
  ),
  50 => 
  array (
    'default' => 1,
    1 => 
    array (
      'all' => 2,
    ),
  ),
  60 => 
  array (
    'default' => 1,
    1 => 
    array (
      'all' => 2,
    ),
  ),
  70 => 
  array (
    'default' => 1,
  ),
  80 => 
  array (
    'default' => 0,
    0 => 
    array (
      'all' => 1,
    ),
  ),
),
    'rechnungen' => array (
  10 => '',
  11 => '',
  20 => '({10[S]} + {11[S]}) / 2->RSGS',
  40 => '',
  50 => '',
  60 => '10 - {20[S]} + {40[S]} - {50[S]}->RSGS',
  70 => 'AVGR({60[S]})->R1GS',
  80 => '{70[1]} + {70[2]} + {70[3]} + {70[4]}->R1G0',
),
    'nullstellen' => array (
  10 => 3,
  11 => 3,
  20 => 3,
  40 => 2,
  50 => 2,
  60 => 2,
  70 => 2,
  80 => 2,
)
 ];
