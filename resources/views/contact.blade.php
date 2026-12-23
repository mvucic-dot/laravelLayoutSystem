@extends("layout")

@section("pageTitle")
    Contact page
@endsection

@section("contactFrom")
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="mb-4">Contact Us</h2>

            <form action="#" method="POST">

                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email address
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">
                        Subject
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="subject"
                        name="subject"
                        placeholder="Enter subject"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">
                        Message
                    </label>

                    <textarea
                        class="form-control"
                        id="message"
                        name="message"
                        rows="5"
                        placeholder="Write your message..."
                        required
                    ></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Submit
                </button>

            </form>

        </div>
    </div>
</div>
@endsection