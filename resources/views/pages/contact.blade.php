@extends('layouts.app')
@section('title', 'About')
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Contact Information</h5>
                    <p class="card-text">Punya pertanyaan mengenai layanan servis atau penawaran harga?
                        <br>Tim kami siap membantu operasional industri Anda.</p>
                    <ul class="list-unstyled">
                        <li><strong>Email :</strong> sales@alto-sentosa.com</li>
                        <li><strong>Phone :</strong> (021) - 5010 1875</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Hubungi Saya</h5>
                    <form action="#">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Enter your name">
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="Enter your email">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Enter your message"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <h4 class="fw-bold mb-3" style="color: #122a46;">Lokasi Kami</h4>
            <div class="card border-0 shadow-sm rounded-2 overflow-hidden mb-3">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.289523774679!2d106.65736227514061!3d-6.22550499376257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fb11753d2bdd%3A0x2a36c7a27d823e43!2sPT%20Alto%20Sentosa!5e0!3m2!1sen!2sid!4v1777643213394!5m2!1sen!2sid" width="100%" height="450"></iframe>
            </div>
        </div>
    </div>
</div>

@endsection