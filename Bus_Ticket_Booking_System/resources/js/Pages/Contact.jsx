import MainLayout from '@/Layouts/MainLayout'
import React from 'react'

function Contact() {
  return (
    <MainLayout>
    <>
    {/* ===== Contact ===== */}
  <section className="section section-alt" id="contact">
    <div className="container text-center">
      <div className="text-center section-heading">
        <h2>Contact Us</h2>
        <p>We are always here to help you</p>
      </div>
      <a href="mailto:support@gobus.com" className="btn btn-busgo btn-lg">Send Message</a>
    </div>
  </section>
    </>
    </MainLayout>
  )
}

export default Contact