import MainLayout from '@/Layouts/MainLayout'
import React from 'react'

function Offer() {
  return (
    <MainLayout>
    <>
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
    </>
    </MainLayout>
  )
}

export default Offer