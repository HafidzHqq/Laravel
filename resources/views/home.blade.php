<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>
  
  <article class="grid grid-cols-2 gap-8 ">
    <x-articel :title="$judul1" :content="$ISI1" />
    <x-articel :title="$judul2" :content="$ISI2" />
    <x-articel :title="$judul3" :content="$ISI3" />
  </article>
  
</x-layout>