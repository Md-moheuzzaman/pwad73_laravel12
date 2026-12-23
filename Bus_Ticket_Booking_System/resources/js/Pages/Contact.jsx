import MainLayout from '@/Layouts/MainLayout'
import React from 'react'

function Contact() {
  return (
    <MainLayout>
    <>
    {/* ===== Contact ===== */}
  <section className="section section-alt contact-section" id="contact">
    <div className="container text-center contact-container">
      <div className="text-center section-heading contact-heading">
        <h2>Contact Us</h2>
        <p>We are always here to help you</p>
      </div>
      <div className="contact-card">
          <form>
            <div className="row g-4">
              <div className="col-md-6">
                <input type="text" className="form-control" placeholder="Your Name" required />
              </div>
              <div className="col-md-6">
                <input type="email" className="form-control" placeholder="Your Email" required />
              </div>
              <div className="col-12">
                <textarea className="form-control" rows={5} placeholder="Your Message" defaultValue={""} />
              </div>
              <div className="col-12">
                <button className="btn btn-busgo btn-lg">
                  Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
    </div>
  </section>


    </>
    </MainLayout>
  )
}

export default Contact