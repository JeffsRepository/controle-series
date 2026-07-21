@component('mail::message')

# Serie {{ $nomeSerie }}

A Série {{ $nomeSerie }} com {{ $qtdTemporadas }} temporadas com {{ $qtdEpisodios }} episódios foi criada
acesse aqui:

@component('mail::button', ['url'=> route('seasons.index', $serieId)])
View Order
@endcomponent

@endcomponent

