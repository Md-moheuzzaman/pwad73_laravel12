import Navbar from '@/Components/Navbar'
import React from 'react'

function Home(props) {
  const {pithas, students,title, msg} = props;
  return (
    <>
    <Navbar /> <hr />
    <h2>This is Homepage</h2> <br />
    {/* {props.title} <br /> */}
    {/* {props.msg} <br /> */}
    {console.log(props)}
    
    {/* {props.pithas.map((x) => 
    (
      <ul>
        <li>{x} <br /></li> 
      </ul>
      )
    )}; */}
    <table border={1}>
        <tr>
          <th>Id</th>
          <th>Name</th>
          <th>Email</th>
          <th>Address</th>
          
        </tr>
    {props.students.map((x) => {
      return(
        <tr>
          <td>{x.id}</td>
          <td>{x.name}</td>
          <td>{x.email}</td>
          <td>{x.address}</td>
          
        </tr>

      )
    }
    
    )}
    </table>
    <br />
    <h3>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Mollitia tempora corporis ipsa quaerat molestias. Accusantium odio magni quos consectetur quas repellendus nulla nam similique? Consequatur assumenda sequi dicta itaque, magnam ullam at. Iure quam odio facere nihil tempore laboriosam suscipit cupiditate, enim explicabo deleniti debitis repellendus quisquam beatae laudantium nemo deserunt minima sint est excepturi dicta. Vero rem nobis enim. Id quae reprehenderit quisquam porro minus! Optio vero quidem, quia non ipsa aperiam ullam? Neque, similique! Incidunt assumenda quia optio aut, expedita unde rem, quos ea id aliquam nesciunt. Voluptatibus, dolorum. Repellat explicabo non assumenda nihil iure tempora repellendus ipsum?</h3>
    
    </>
  )
}

export default Home