import React from 'react'

function Main() {
  return (
    <>
    <main>
  {/* ===== Hero ===== */}
  <section className="hero" id="home">
    <div className="container text-center hero-content">
      <span className="hero-badge">India's Trusted Travel Platform</span>
      <h1 className="hero-title">Travel Across India Comfortably &amp; Affordably</h1>
      <p className="hero-text">
        Book bus tickets instantly with secure payments, premium travel
        experience, and exciting discounts.
      </p>
      <div className="d-flex justify-content-center gap-3 flex-wrap">
        <a href="#search-section" className="btn btn-busgo btn-lg">Book Tickets</a>
        <a href="#routes" className="btn btn-link hero-link btn-lg">Explore Routes</a>
      </div>
    </div>
  </section>
  {/* ===== Search form ===== */}
  <section className="search-section" id="search-section">
    <div className="container">
      <form className="search-card" id="searchForm">
        <div className="row g-3 align-items-end">
          <div className="col-md-3">
            <label className="form-label" htmlFor="from">From</label>
            <input id="from" className="form-control" placeholder="Leaving from" required />
          </div>
          <div className="col-md-3">
            <label className="form-label" htmlFor="to">To</label>
            <input id="to" className="form-control" placeholder="Going to" required />
          </div>
          <div className="col-md-3">
            <label className="form-label" htmlFor="date">Travel Date</label>
            <input id="date" type="date" className="form-control" required />
          </div>
          <div className="col-md-3">
            <button type="submit" className="btn btn-busgo w-100">Search Buses</button>
          </div>
        </div>
        <p className="search-message mb-0 mt-3 d-none" id="searchMessage" />
      </form>
    </div>
  </section>
  {/* ===== Offers ===== */}
  <section className="section" id="offers">
    <div className="container">
      <div className="text-center section-heading">
        <h2>Trending Offers</h2>
        <p>Save more on every journey</p>
      </div>
      <div className="row g-4">
        <div className="col-md-6 col-lg-4">
          <div className="card offer-card h-100">
            <div className="offer-img" style={{background: 'linear-gradient(135deg, #f59e0b, #b45309)'}}>
              <span className="offer-icon">🎟️</span><span className="offer-badge">Limited Time</span>
            </div>
            <div className="card-body d-flex flex-column">
              <h5 className="card-title">Flat 50% OFF</h5>
              <p className="card-text">Get flat 50% off on your first bus booking across India.</p>
              <button className="btn btn-busgo mt-auto align-self-start">Grab Deal</button>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4">
          <div className="card offer-card h-100">
            <div className="offer-img" style={{background: 'linear-gradient(135deg, #6366f1, #312e81)'}}>
              <span className="offer-icon">🚌</span><span className="offer-badge">Premium</span>
            </div>
            <div className="card-body d-flex flex-column">
              <h5 className="card-title">Luxury Bus Deals</h5>
              <p className="card-text">Travel in style with premium sleeper and recliner coaches.</p>
              <button className="btn btn-busgo mt-auto align-self-start">View Offer</button>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4">
          <div className="card offer-card h-100">
            <div className="offer-img" style={{background: 'linear-gradient(135deg, #14b8a6, #115e59)'}}>
              <span className="offer-icon">🌄</span><span className="offer-badge">Weekend</span>
            </div>
            <div className="card-body d-flex flex-column">
              <h5 className="card-title">Weekend Special</h5>
              <p className="card-text">Plan a getaway and enjoy special fares every weekend.</p>
              <button className="btn btn-busgo mt-auto align-self-start">Explore</button>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4">
          <div className="card offer-card h-100">
            <div className="offer-img" style={{background: 'linear-gradient(135deg, #22c55e, #166534)'}}>
              <span className="offer-icon">💸</span><span className="offer-badge">Cashback</span>
            </div>
            <div className="card-body d-flex flex-column">
              <h5 className="card-title">Instant Cashback</h5>
              <p className="card-text">Pay with wallets or UPI and get instant cashback rewards.</p>
              <button className="btn btn-busgo mt-auto align-self-start">Claim Now</button>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4">
          <div className="card offer-card h-100">
            <div className="offer-img" style={{background: 'linear-gradient(135deg, #f97316, #9a3412)'}}>
              <span className="offer-icon">☀️</span><span className="offer-badge">Summer</span>
            </div>
            <div className="card-body d-flex flex-column">
              <h5 className="card-title">Summer Escape</h5>
              <p className="card-text">Beat the heat with great deals on hill station routes.</p>
              <button className="btn btn-busgo mt-auto align-self-start">View Deal</button>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4">
          <div className="card offer-card h-100">
            <div className="offer-img" style={{background: 'linear-gradient(135deg, #ec4899, #831843)'}}>
              <span className="offer-icon">🎓</span><span className="offer-badge">Student</span>
            </div>
            <div className="card-body d-flex flex-column">
              <h5 className="card-title">Student Discounts</h5>
              <p className="card-text">Students get extra savings on every ticket with a valid ID.</p>
              <button className="btn btn-busgo mt-auto align-self-start">Apply Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* ===== Popular Routes ===== */}
  <section className="section section-alt" id="routes">
    <div className="container">
      <div className="text-center section-heading">
        <h2>Popular Routes</h2>
        <p>Top routes preferred by travelers</p>
      </div>
      <div className="row g-4">
        <div className="col-md-6 col-lg-4">
          <div className="card route-card h-100">
            <div className="card-body">
              <div className="d-flex justify-content-between align-items-center mb-3">
                <span className="route-type">AC Sleeper</span><span className="route-rating">⭐ 4.7</span>
              </div>
              <h4 className="route-title">Delhi → Jaipur</h4>
              <p className="route-amenities">WiFi • Charging Port • Recliner Seats</p>
              <div className="d-flex justify-content-between align-items-center mt-4">
                <span className="route-price">₹799</span>
                <button className="btn btn-busgo">Book Now</button>
              </div>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4">
          <div className="card route-card h-100">
            <div className="card-body">
              <div className="d-flex justify-content-between align-items-center mb-3">
                <span className="route-type">Luxury Coach</span><span className="route-rating">⭐ 4.8</span>
              </div>
              <h4 className="route-title">Mumbai → Pune</h4>
              <p className="route-amenities">Live Tracking • Water Bottle • AC</p>
              <div className="d-flex justify-content-between align-items-center mt-4">
                <span className="route-price">₹599</span>
                <button className="btn btn-busgo">Book Now</button>
              </div>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4">
          <div className="card route-card h-100">
            <div className="card-body">
              <div className="d-flex justify-content-between align-items-center mb-3">
                <span className="route-type">Express</span><span className="route-rating">⭐ 4.6</span>
              </div>
              <h4 className="route-title">Bhopal → Indore</h4>
              <p className="route-amenities">Comfortable Seats • Fast Travel</p>
              <div className="d-flex justify-content-between align-items-center mt-4">
                <span className="route-price">₹499</span>
                <button className="btn btn-busgo">Book Now</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* ===== FAQ ===== */}
  <section className="section" id="faq">
    <div className="container">
      <div className="text-center section-heading">
        <h2>Frequently Asked Questions</h2>
        <p>Quick answers for common queries</p>
      </div>
      <div className="accordion faq-accordion mx-auto" id="faqAccordion">
        <div className="accordion-item">
          <h2 className="accordion-header">
            <button className="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-1" aria-expanded="true" aria-controls="faq-1">How can I book bus tickets?</button>
          </h2>
          <div id="faq-1" className="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div className="accordion-body">Enter your starting point, destination and travel date, pick a bus and seat, then pay securely to get your ticket instantly.</div>
          </div>
        </div>
        <div className="accordion-item">
          <h2 className="accordion-header">
            <button className="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-2" aria-expanded="false" aria-controls="faq-2">Can I cancel my ticket?</button>
          </h2>
          <div id="faq-2" className="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div className="accordion-body">Yes. You can cancel from your bookings page. Refund amount depends on how close to departure you cancel.</div>
          </div>
        </div>
        <div className="accordion-item">
          <h2 className="accordion-header">
            <button className="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-3" aria-expanded="false" aria-controls="faq-3">Are online payments secure?</button>
          </h2>
          <div id="faq-3" className="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div className="accordion-body">Yes. All payments are encrypted and processed through trusted payment gateways.</div>
          </div>
        </div>
        <div className="accordion-item">
          <h2 className="accordion-header">
            <button className="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-4" aria-expanded="false" aria-controls="faq-4">Can I choose my seat?</button>
          </h2>
          <div id="faq-4" className="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div className="accordion-body">Yes. After selecting a bus you can pick any available seat from the seat map.</div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* ===== Contact ===== */}
  <section className="section section-alt" id="contact">
    <div className="container text-center">
      <div className="text-center section-heading">
        <h2>Contact Us</h2>
        <p>We are always here to help you</p>
      </div>
      <a href="mailto:support@busgo.com" className="btn btn-busgo btn-lg">Send Message</a>
    </div>
  </section>
</main>
    </>
  )
}

export default Main