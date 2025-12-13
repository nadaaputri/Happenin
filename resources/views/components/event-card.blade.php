<div id="event-section">

    <div class="event-card">
        <div class="event-card-image"></div>
        
        <div class="event-info">
            <div class="event-date">
                {{ $event['tanggal_event'] ?? 'Sen, 15 Jan • 19:00 WIB' }}
            </div>
            
            <h4>{{ $event['judul'] ?? 'Event Card Title' }}</h4>
            
            <!-- price -->
            <!--<p class="text-[0.9rem] text-gray-600 mb-2.5">
                {{ $event['price'] ?? 'Mulai dari Rp 50.000' }}
            </p> -->

            <!-- location -->
            <p class="text-[0.85rem] text-gray-500">
                {{ $event['lokasi'] ?? 'Lokasi Event' }}
            </p>
            
            <div class="card-actions mt-2">
                <a 
                    href="/events/edit/{{ $event['id'] ?? 1 }}" 
                    class="btn-edit"
                >
                    Detail
                </a>
            </div>
        </div>
    </div>

</div>
