import MainLayout from '@/Layouts/MainLayout'
import React from 'react'

function Routes() {
  return (
    <MainLayout>
    <>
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
    </>
    </MainLayout>
  )
}

export default Routes