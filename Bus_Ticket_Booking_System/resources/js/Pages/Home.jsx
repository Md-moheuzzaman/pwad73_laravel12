import Header from '@/Components/Header'
import MainLayout from '@/Layouts/MainLayout'
import { Head } from '@inertiajs/react'
import React from 'react'

function Home() {
  return (
    <MainLayout>
    <>
    
  {/* ===== Hero ===== */}
  <section className="hero" id="home">
    <div className="container text-center hero-content">
      <span className="hero-badge">Bangladesh's Trusted Travel Platform</span>
      <h1 className="hero-title">Travel Across Bangladesh Comfortably &amp; Affordably</h1>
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
              <h4 className="route-title">Dhaka → Bogura</h4>
              <p className="route-amenities">WiFi • Charging Port • Recliner Seats</p>
              <div className="d-flex justify-content-between align-items-center mt-4">
                <span className="route-price">599</span>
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
              <h4 className="route-title">Dhaka → Chittagong</h4>
              <p className="route-amenities">Live Tracking • Water Bottle • AC</p>
              <div className="d-flex justify-content-between align-items-center mt-4">
                <span className="route-price">899</span>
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
              <h4 className="route-title">Dhaka → Cox's Bazar</h4>
              <p className="route-amenities">Comfortable Seats • Fast Travel</p>
              <div className="d-flex justify-content-between align-items-center mt-4">
                <span className="route-price">1499</span>
                <button className="btn btn-busgo">Book Now</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  {/* ===== FAQ ===== */}
  
  

    </>
    </MainLayout>
  );
}

export default Home