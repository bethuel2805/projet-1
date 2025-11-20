@extends('layouts.app')

@section('title', 'Contactez-nous - Dimossi BeautyLux')

@section('content')
<div class="container">
    <!-- Contact Header -->
    <section class="contact-header">
        <h1 class="page-title">Contactez-Nous</h1>
        <p class="page-subtitle">Nous sommes à votre écoute pour répondre à toutes vos questions</p>
    </section>

    <div class="contact-content">
        <!-- Contact Information -->
        <div class="contact-info-section">
            <div class="contact-info-card">
                <div class="info-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                </div>
                <h3>Adresse</h3>
                <p>123 Avenue de la Beauté<br>75008 Paris, France</p>
            </div>

            <div class="contact-info-card">
                <div class="info-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </div>
                <h3>Téléphone</h3>
                <p>+33 1 23 45 67 89<br>Lun-Ven : 9h-18h</p>
            </div>

            <div class="contact-info-card">
                <div class="info-icon">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </div>
                <h3>Email</h3>
                <p>contact@dimossi-beautylux.fr<br>info@dimossi-beautylux.fr</p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-section">
            <h2 class="form-title">Envoyez-nous un Message</h2>
            
            @if(session('success'))
                <div class="alert alert-success">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nom Complet *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            class="form-control @error('name') error @enderror"
                            required
                        >
                        @error('name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            class="form-control @error('email') error @enderror"
                            required
                        >
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Sujet *</label>
                    <input 
                        type="text" 
                        id="subject" 
                        name="subject" 
                        value="{{ old('subject') }}" 
                        class="form-control @error('subject') error @enderror"
                        required
                    >
                    @error('subject')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="6" 
                        class="form-control @error('message') error @enderror"
                        required
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-large">
                    Envoyer le Message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

