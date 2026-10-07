<?php

class TestableDashactivity extends dashactivity
{
    public function exposeGetReferer($dateFrom, $dateTo, $limit = 3)
    {
        return $this->getReferer($dateFrom, $dateTo, $limit);
    }
}
